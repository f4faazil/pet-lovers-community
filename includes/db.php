<?php
/**
 * CSV flat-file database helper functions.
 * All functions use flock() for file locking.
 */

/**
 * Read all rows from a CSV file.
 * Returns an array of associative arrays (header => value).
 */
function csv_read(string $filepath): array
{
    if (!file_exists($filepath)) {
        return [];
    }
    $rows = [];
    $fh = fopen($filepath, 'r');
    if ($fh === false) {
        return [];
    }
    flock($fh, LOCK_SH);
    $headers = null;
    while (($data = fgetcsv($fh)) !== false) {
        if ($headers === null) {
            $headers = $data;
            continue;
        }
        if (count($data) === count($headers)) {
            $rows[] = array_combine($headers, $data);
        }
    }
    flock($fh, LOCK_UN);
    fclose($fh);
    return $rows;
}

/**
 * Write all rows (with header) to a CSV file, overwriting its contents.
 * $rows must be an array of associative arrays all sharing the same keys.
 */
function csv_write(string $filepath, array $rows): void
{
    // Read headers before acquiring the write lock (avoid same-process flock deadlock)
    $existingHeaders = empty($rows) ? csv_headers($filepath) : [];

    $fh = fopen($filepath, 'w');
    if ($fh === false) {
        return;
    }
    flock($fh, LOCK_EX);
    if (!empty($rows)) {
        fputcsv($fh, array_keys(reset($rows)));
        foreach ($rows as $row) {
            fputcsv($fh, array_values($row));
        }
    } elseif (!empty($existingHeaders)) {
        fputcsv($fh, $existingHeaders);
    }
    flock($fh, LOCK_UN);
    fclose($fh);
}

/**
 * Append a single row to a CSV file.
 * $row is an associative array matching the file's header.
 */
function csv_append(string $filepath, array $row): void
{
    $fh = fopen($filepath, 'a');
    if ($fh === false) {
        return;
    }
    flock($fh, LOCK_EX);
    fputcsv($fh, array_values($row));
    flock($fh, LOCK_UN);
    fclose($fh);
}

/**
 * Read and return only the header row of a CSV file.
 */
function csv_headers(string $filepath): array
{
    if (!file_exists($filepath)) {
        return [];
    }
    $fh = fopen($filepath, 'r');
    if ($fh === false) {
        return [];
    }
    flock($fh, LOCK_SH);
    $headers = fgetcsv($fh) ?: [];
    flock($fh, LOCK_UN);
    fclose($fh);
    return $headers;
}

/**
 * Find the first row where $column equals $value.
 * Returns the row as an associative array, or null if not found.
 */
function csv_find(string $filepath, string $column, string $value): ?array
{
    $rows = csv_read($filepath);
    foreach ($rows as $row) {
        if (isset($row[$column]) && $row[$column] === $value) {
            return $row;
        }
    }
    return null;
}

/**
 * Update the first row where $column === $value with $newData.
 * Returns true if a row was updated, false otherwise.
 */
function csv_update(string $filepath, string $column, string $value, array $newData): bool
{
    $rows = csv_read($filepath);
    $updated = false;
    foreach ($rows as &$row) {
        if (isset($row[$column]) && $row[$column] === $value) {
            foreach ($newData as $k => $v) {
                if (array_key_exists($k, $row)) {
                    $row[$k] = $v;
                }
            }
            $updated = true;
            break;
        }
    }
    unset($row);
    if ($updated) {
        $fh = fopen($filepath, 'w');
        if ($fh === false) {
            return false;
        }
        flock($fh, LOCK_EX);
        if (!empty($rows)) {
            fputcsv($fh, array_keys(reset($rows)));
            foreach ($rows as $r) {
                fputcsv($fh, array_values($r));
            }
        }
        flock($fh, LOCK_UN);
        fclose($fh);
    }
    return $updated;
}

/**
 * Delete all rows where $column === $value.
 */
function csv_delete(string $filepath, string $column, string $value): void
{
    // Read all data (including headers) before acquiring the write lock
    $rows    = csv_read($filepath);
    $headers = !empty($rows) ? array_keys(reset($rows)) : csv_headers($filepath);

    $remaining = array_values(array_filter($rows, fn($r) => !isset($r[$column]) || $r[$column] !== $value));

    $fh = fopen($filepath, 'w');
    if ($fh === false) {
        return;
    }
    flock($fh, LOCK_EX);
    fputcsv($fh, $headers);
    foreach ($remaining as $r) {
        fputcsv($fh, array_values($r));
    }
    flock($fh, LOCK_UN);
    fclose($fh);
}
