<?php

if (!function_exists('calculate_late_fine')) {
    /**
     * Kira denda lewat RM5 sehari
     *
     * @param string $endTime Tarikh patut pulang (Y-m-d H:i:s)
     * @param string|null $returnedAt Tarikh sebenar dipulangkan
     * @return array
     */
    function calculate_late_fine(string $endTime, ?string $returnedAt = null): array
    {
        $due = new \DateTime($endTime);
        $return = $returnedAt ? new \DateTime($returnedAt) : new \DateTime();

        // Jika dipulangkan sebelum atau tepat pada masanya
        if ($return <= $due) {
            return [
                'late_days'   => 0,
                'fine_amount' => 0.00,
                'is_late'     => false,
            ];
        }

        // Kira perbezaan masa
        $diff = $due->diff($return);
        $days = (int) $diff->days;

        // Jika lewat beberapa jam/minit tetapi belum cecah 24 jam penuh, kira minimum 1 hari
        if ($days === 0 && ($diff->h > 0 || $diff->i > 0)) {
            $days = 1;
        }

        $ratePerDay = 5.00;
        $totalFine = $days * $ratePerDay;

        return [
            'late_days'   => $days,
            'fine_amount' => $totalFine,
            'is_late'     => true,
        ];
    }
}