<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Player;
use App\Services\CardCatalog;
use App\Services\ContentLocalization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    private function player(bool $admin = false): Player
    {
        $player = Player::create(['login' => 'visitor'.($admin ? 'admin' : ''), 'password' => Hash::make('password123')]);
        $player->is_admin = $admin;
        $player->save();
        return $player;
    }

    public function test_public_pages_render(): void
    {
        foreach (['/cards', '/decks', '/shop', '/cart', '/login'] as $path) $this->get($path)->assertOk();
    }

    public function test_registration_creates_a_regular_player(): void
    {
        $this->post('/register', [
            'login' => 'newplayer', 'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect('/');
        $this->assertDatabaseHas('players', ['login' => 'newplayer', 'is_admin' => false]);
    }

    public function test_only_admin_can_publish(): void
    {
        $data = ['title' => 'Проверенная новость', 'category' => 'Новость', 'body' => str_repeat('Новость. ', 8)];
        $this->actingAs($this->player())->post('/admin/articles', $data)->assertForbidden();
        $this->assertDatabaseCount('articles', 0);
        $this->actingAs($this->player(true))->post('/admin/articles', $data)->assertRedirect('/admin');
        $this->assertDatabaseCount('articles', 1);
    }

    public function test_deck_requires_eight_unique_known_cards_and_is_owned(): void
    {
        $this->actingAs($this->player());
        $this->post('/decks', ['name' => 'test', 'cards' => array_fill(0, 8, 'knight')])->assertSessionHasErrors();
        $this->post('/decks', ['name' => 'test', 'cards' => ['knight','archers','giant','fireball','musketeer','mini-pekka','arrows','unknown']])->assertSessionHasErrors();
        $this->assertDatabaseCount('decks', 0);
        $this->post('/decks', ['name' => 'test', 'cards' => ['knight','archers','giant','fireball','musketeer','mini-pekka','arrows','valkyrie']])->assertRedirect('/decks');
        $this->assertDatabaseCount('decks', 1);
    }

    public function test_cart_uses_session(): void
    {
        $this->post('/cart/gems')->assertRedirect();
        $this->get('/cart')->assertSee('Мешочек самоцветов');
        $this->post('/cart/gems/remove')->assertRedirect();
        $this->get('/cart')->assertSee('Пока пусто');
    }

    public function test_card_catalog_has_russian_names_and_search_supports_both_languages(): void
    {
        $card = app(CardCatalog::class)->find('knight');
        $this->assertSame('Рыцарь', $card['name']);
        $this->assertSame('Войска', $card['type_label']);

        $this->get('/cards?q='.urlencode('Рыцарь'))->assertOk()->assertSee('Рыцарь');
        $this->get('/cards?q=Knight')->assertOk()->assertSee('Рыцарь');
        $this->get('/decks')->assertOk()->assertSee('Рыцарь');
    }

    public function test_news_localization_translates_titles_and_dates(): void
    {
        $item = app(ContentLocalization::class)->news([
            'title' => 'End of Support for Older Devices', 'date' => '26 Nov 2026', 'update' => false,
        ]);
        $this->assertSame('Прекращение поддержки старых устройств', $item['title']);
        $this->assertSame('26 ноября 2026', $item['date']);
    }
}
