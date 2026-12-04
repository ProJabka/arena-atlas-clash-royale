<?php

namespace App\Services;

use Carbon\Carbon;

class ContentLocalization
{
    private const CARD_NAMES = [
        'knight' => 'Рыцарь', 'archers' => 'Лучницы', 'goblins' => 'Гоблины',
        'giant' => 'Гигант', 'pekka' => 'П.Е.К.К.А.', 'minions' => 'Миньоны',
        'balloon' => 'Воздушный шар', 'witch' => 'Ведьма', 'barbarians' => 'Варвары',
        'golem' => 'Голем', 'skeletons' => 'Скелеты', 'valkyrie' => 'Валькирия',
        'skeleton-army' => 'Армия скелетов', 'bomber' => 'Подрывник', 'musketeer' => 'Мушкетёр',
        'baby-dragon' => 'Дракончик', 'prince' => 'Принц', 'wizard' => 'Колдун',
        'mini-pekka' => 'Мини П.Е.К.К.А.', 'spear-goblins' => 'Гоблины-копейщики',
        'giant-skeleton' => 'Гигантский скелет', 'hog-rider' => 'Всадник на кабане',
        'minion-horde' => 'Орда миньонов', 'ice-wizard' => 'Ледяной колдун',
        'royal-giant' => 'Королевский гигант', 'guards' => 'Стражи',
        'princess' => 'Принцесса', 'dark-prince' => 'Тёмный принц',
        'three-musketeers' => 'Три мушкетёра', 'lava-hound' => 'Адская гончая',
        'ice-spirit' => 'Ледяной дух', 'fire-spirit' => 'Огненный дух',
        'miner' => 'Шахтёр', 'sparky' => 'Спарки', 'bowler' => 'Вышибала',
        'lumberjack' => 'Дровосек', 'battle-ram' => 'Боевой таран',
        'inferno-dragon' => 'Адский дракон', 'ice-golem' => 'Ледяной голем',
        'mega-minion' => 'Мегаминьон', 'dart-goblin' => 'Гоблин с дротиками',
        'goblin-gang' => 'Банда гоблинов', 'electro-wizard' => 'Электроколдун',
        'elite-barbarians' => 'Элитные варвары', 'hunter' => 'Охотник',
        'executioner' => 'Палач', 'bandit' => 'Бандитка',
        'royal-recruits' => 'Королевские рекруты', 'night-witch' => 'Ночная ведьма',
        'bats' => 'Летучие мыши', 'royal-ghost' => 'Королевский призрак',
        'ram-rider' => 'Всадница на баране', 'zappies' => 'Электрические машины',
        'rascals' => 'Проказники', 'cannon-cart' => 'Пушка на колёсах',
        'mega-knight' => 'Мегарыцарь', 'skeleton-barrel' => 'Бочка со скелетами',
        'flying-machine' => 'Летательная машина', 'wall-breakers' => 'Стенобои',
        'royal-hogs' => 'Королевские кабаны', 'goblin-giant' => 'Гоблин-гигант',
        'fisherman' => 'Рыбак', 'magic-archer' => 'Магический лучник',
        'electro-dragon' => 'Электродракон', 'firecracker' => 'Фейерверк',
        'mighty-miner' => 'Могучий шахтёр', 'super-witch' => 'Суперведьма',
        'elixir-golem' => 'Эликсирный голем', 'battle-healer' => 'Боевой лекарь',
        'skeleton-king' => 'Король скелетов', 'super-lava-hound' => 'Суперадская гончая',
        'super-magic-archer' => 'Супермагический лучник', 'archer-queen' => 'Королева лучниц',
        'santa-hog-rider' => 'Праздничный всадник на кабане',
        'golden-knight' => 'Золотой рыцарь', 'super-ice-golem' => 'Суперледяной голем',
        'monk' => 'Монах', 'super-archers' => 'Суперлучницы',
        'skeleton-dragons' => 'Скелеты-драконы', 'terry' => 'Терри',
        'super-mini-pekka' => 'Супермини П.Е.К.К.А.', 'mother-witch' => 'Мать-ведьма',
        'electro-spirit' => 'Электрический дух', 'electro-giant' => 'Электрогигант',
        'raging-prince' => 'Разъярённый принц', 'phoenix' => 'Феникс',
        'cannon' => 'Пушка', 'goblin-hut' => 'Хижина гоблинов', 'mortar' => 'Мортира',
        'inferno-tower' => 'Адская башня', 'bomb-tower' => 'Башня-бомбёжка',
        'barbarian-hut' => 'Хижина варваров', 'tesla' => 'Тесла',
        'elixir-collector' => 'Сборщик эликсира', 'x-bow' => 'Арбалет',
        'tombstone' => 'Надгробие', 'furnace' => 'Печь',
        'goblin-cage' => 'Клетка с гоблином', 'goblin-drill' => 'Бур гоблинов',
        'party-hut' => 'Праздничная хижина', 'fireball' => 'Огненный шар',
        'arrows' => 'Стрелы', 'rage' => 'Ярость', 'rocket' => 'Ракета',
        'goblin-barrel' => 'Бочка с гоблинами', 'freeze' => 'Заморозка',
        'mirror' => 'Зеркало', 'lightning' => 'Молния', 'zap' => 'Разряд',
        'poison' => 'Яд', 'graveyard' => 'Кладбище', 'the-log' => 'Бревно',
        'tornado' => 'Торнадо', 'clone' => 'Клон', 'earthquake' => 'Землетрясение',
        'barbarian-barrel' => 'Бочка с варваром', 'heal-spirit' => 'Дух исцеления',
        'giant-snowball' => 'Гигантский снежок', 'royal-delivery' => 'Королевская доставка',
    ];

    private const TYPE_NAMES = ['Troop' => 'Войска', 'Spell' => 'Заклинания', 'Building' => 'Здания'];
    private const RARITY_NAMES = [
        'Common' => 'Обычная', 'Rare' => 'Редкая', 'Epic' => 'Эпическая',
        'Legendary' => 'Легендарная', 'Champion' => 'Чемпион',
    ];

    private const NEWS_TITLES = [
        'End of Support for Older Devices' => 'Прекращение поддержки старых устройств',
        'Crown Series!' => 'Королевская серия!',
        'New Season: King vs. King!' => 'Новый сезон: король против короля!',
        'Merge Tactics: Season 11 (November Changes)' => 'Тактика слияния: изменения ноября в 11-м сезоне',
        'Merge Tactics: Season 11 Balance Changes' => 'Тактика слияния: изменения баланса в 11-м сезоне',
        'October Balance Changes' => 'Октябрьские изменения баланса',
    ];

    public function card(array $card): array
    {
        $card['original_name'] = $card['name'];
        $card['name'] = self::CARD_NAMES[$card['key']] ?? 'Карта №'.$card['id'];
        $card['type_label'] = self::TYPE_NAMES[$card['type']] ?? 'Карта';
        $card['rarity_label'] = self::RARITY_NAMES[$card['rarity']] ?? 'Особая';
        // Источник содержит только английское описание. Не приписываем карте непроверенные способности.
        $role = match ($card['type']) {
            'Troop' => 'Боец для размещения на арене.',
            'Building' => 'Постройка для размещения на арене.',
            'Spell' => 'Заклинание для применения в бою.',
            default => 'Игровая карта.',
        };
        $card['description'] = $role.' Стоимость: '.$card['elixir'].' ед. эликсира.';

        return $card;
    }

    public function news(array $item): array
    {
        $item['title'] = self::NEWS_TITLES[$item['title']]
            ?? ($item['update'] ? 'Заметка об обновлении Clash Royale' : 'Новая публикация Clash Royale');

        try {
            $item['date'] = Carbon::parse($item['date'])->locale('ru')->translatedFormat('j F Y');
        } catch (\Throwable) {
            $item['date'] = 'Дата не указана';
        }

        return $item;
    }
}
