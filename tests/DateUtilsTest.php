<?php
require_once __DIR__ . '/../src/DateUtils.php';

function testFormatToSpanish() {
    $input = '2025-09-16';
    $expected = '16/09/2025';
    $result = DateUtils::formatToSpanish($input);
    if ($result === $expected) {
        echo "Test OK\n";
    } else {
        echo "Test FAIL: esperado $expected, obtenido $result\n";
    }
}

testFormatToSpanish();
