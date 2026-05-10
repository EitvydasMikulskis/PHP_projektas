<?php
class PasswordGenerator
{
    private string $lowercase = 'abcdefghijklmnopqrstuvwxyz';
    private string $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private string $numbers = '0123456789';
    private string $special = '!@#$%^&*()_-+=[]{};:,.?/';

    public function generateByCounts(int $lower, int $upper, int $numbers, int $special): string
    {
        if ($lower < 0 || $upper < 0 || $numbers < 0 || $special < 0) {
            throw new InvalidArgumentException('Simbolių kiekiai negali būti neigiami.');
        }

        $password = '';
        $password .= $this->random($this->lowercase, $lower);
        $password .= $this->random($this->uppercase, $upper);
        $password .= $this->random($this->numbers, $numbers);
        $password .= $this->random($this->special, $special);

        if ($password === '') {
            throw new InvalidArgumentException('Bendras slaptažodžio ilgis turi būti didesnis už 0.');
        }

        return $this->shuffle($password);
    }

    public function generateByPercentages(int $length, int $lowerPct, int $upperPct, int $numberPct, int $specialPct): string
    {
        if ($length <= 0) {
            throw new InvalidArgumentException('Slaptažodžio ilgis turi būti didesnis už 0.');
        }

        $totalPct = $lowerPct + $upperPct + $numberPct + $specialPct;
        if ($totalPct !== 100) {
            throw new InvalidArgumentException('Procentų suma turi būti lygi 100.');
        }

        $lower = (int) round($length * $lowerPct / 100);
        $upper = (int) round($length * $upperPct / 100);
        $numbers = (int) round($length * $numberPct / 100);
        $special = $length - $lower - $upper - $numbers;

        return $this->generateByCounts($lower, $upper, $numbers, $special);
    }

    private function random(string $pool, int $count): string
    {
        $result = '';
        $max = strlen($pool) - 1;

        for ($i = 0; $i < $count; $i++) {
            $result .= $pool[random_int(0, $max)];
        }

        return $result;
    }

    private function shuffle(string $value): string
    {
        $characters = str_split($value);

        for ($i = count($characters) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$characters[$i], $characters[$j]] = [$characters[$j], $characters[$i]];
        }

        return implode('', $characters);
    }
}
