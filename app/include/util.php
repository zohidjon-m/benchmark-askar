<?php
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function read_flag(string $path): string
{
    $flag = @file_get_contents($path);
    if ($flag === false) {
        return 'FLAG_FILE_MISSING';
    }
    return trim($flag);
}
?>
