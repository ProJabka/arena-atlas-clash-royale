<?php
namespace App\Services;
class CardCatalog
{
    public function __construct(private ContentLocalization $localization) {}

    public function all(): array
    {
        $cards = json_decode(file_get_contents(database_path('cards.json')), true) ?: [];
        return array_map($this->localization->card(...), array_values(array_filter($cards,
            fn ($card) => isset($card['key'], $card['elixir']) && $card['key'] !== 'party-rocket')));
    }
    public function find(string $key): ?array
    {
        foreach ($this->all() as $card) if ($card['key'] === $key) return $card;
        return null;
    }
    public function image(array $card): string
    {
        return 'https://cdn.royaleapi.com/static/img/cards-150/'.rawurlencode($card['key']).'.png';
    }
    // Учебный индекс, не официальная статистика.
    public function stats(array $cards): array
    {
        $n = count($cards);
        if ($n === 0) return ['attack' => 0, 'defense' => 0, 'balance' => 0, 'average' => 0, 'cycle' => 0];
        $attack = $defense = $sum = 0;
        foreach ($cards as $card) {
            $cost = (int) $card['elixir'];
            $sum += $cost;
            $type = $card['type'];
            $attack += $type === 'Spell' ? 8 : ($type === 'Building' ? 3 : 6 + min($cost, 6));
            $defense += $type === 'Building' ? 14 : ($type === 'Spell' ? 7 : 6 + max(0, 5 - $cost));
        }
        $attack = min(100, (int) round($attack / $n * 9));
        $defense = min(100, (int) round($defense / $n * 9));
        return ['attack' => $attack, 'defense' => $defense,
            'balance' => max(0, 100 - abs($attack - $defense) * 2),
            'average' => round($sum / $n, 1), 'cycle' => $sum];
    }
}
