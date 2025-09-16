<?php
/**
 * Utilidades para manejo de fechas
 */
class DateUtils {
    /**
     * Formatea una fecha en formato YYYY-MM-DD a DD/MM/YYYY
     */
    public static function formatToSpanish($date) {
        $dt = date_create($date);
        if (!$dt) return false;
        return date_format($dt, 'd/m/Y');
    }
}
