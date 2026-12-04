<?php
namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Deck;
use App\Services\CardCatalog;
use App\Services\OfficialNews;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PortalController extends Controller
{
    public const PRODUCTS = [
        'royal-pass' => ['name' => 'Королевский пропуск', 'price' => 499, 'old' => 699, 'icon' => '👑', 'label' => '−29%', 'description' => 'Воображаемый пропуск сезона'],
        'gems' => ['name' => 'Мешочек самоцветов', 'price' => 299, 'old' => 399, 'icon' => '💎', 'label' => '−25%', 'description' => 'Исключительно для демонстрации'],
        'chest' => ['name' => 'Легендарный сундук', 'price' => 349, 'old' => 499, 'icon' => '🧰', 'label' => '−30%', 'description' => 'Учебный товар, без выдачи в игре'],
        'emote' => ['name' => 'Набор эмоций', 'price' => 149, 'old' => 249, 'icon' => '😎', 'label' => '−40%', 'description' => 'Коллекция вымышленных эмоций'],
    ];
    public function home(OfficialNews $news, CardCatalog $catalog)
    {
        return view('portal.home', ['feed' => $news->get(), 'articles' => Article::latest()->take(3)->get(),
            'featured' => array_slice($catalog->all(), 0, 4), 'cardCount' => count($catalog->all())]);
    }
    public function news(OfficialNews $news)
    {
        return view('portal.news', ['feed' => $news->get(), 'articles' => Article::latest()->get(), 'updatesOnly' => false]);
    }
    public function updates(OfficialNews $news)
    {
        return view('portal.news', ['feed' => $news->get(), 'articles' => Article::where('category', 'Обновление')->latest()->get(), 'updatesOnly' => true]);
    }
    public function cards(Request $request, CardCatalog $catalog)
    {
        $all = $catalog->all();
        $q = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $filtered = array_values(array_filter($all, fn ($c) => ($q === '' || mb_stripos($c['name'], $q) !== false
                || mb_stripos($c['original_name'], $q) !== false)
            && ($type === '' || $c['type'] === $type)));
        return view('portal.cards', compact('filtered', 'q', 'type', 'all'));
    }
    public function decks(CardCatalog $catalog)
    {
        $saved = auth()->check() ? Deck::where('player_id', auth()->id())->latest()->get() : collect();
        return view('portal.decks', ['cards' => $catalog->all(), 'saved' => $saved, 'catalog' => $catalog]);
    }
    public function saveDeck(Request $request, CardCatalog $catalog)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80'],
            'cards' => ['required', 'array', 'size:8'], 'cards.*' => ['required', 'string', 'distinct']]);
        foreach ($data['cards'] as $key) {
            if (!$catalog->find($key)) throw ValidationException::withMessages(['cards' => 'В колоде есть неизвестная карта.']);
        }
        Deck::create(['player_id' => auth()->id(), 'name' => $data['name'], 'cards' => array_values($data['cards'])]);
        return redirect()->route('decks')->with('success', 'Колода сохранена.');
    }
    public function deleteDeck(Deck $deck)
    {
        abort_unless($deck->player_id === auth()->id(), 403);
        $deck->delete();
        return back()->with('success', 'Колода удалена.');
    }
    public function shop() { return view('portal.shop', ['products' => self::PRODUCTS]); }
    public function cart(Request $request)
    {
        $items = [];
        foreach ($request->session()->get('cart', []) as $key => $quantity) {
            if (isset(self::PRODUCTS[$key])) $items[$key] = ['product' => self::PRODUCTS[$key], 'quantity' => $quantity];
        }
        return view('portal.cart', compact('items'));
    }
    public function addCart(Request $request, string $product)
    {
        abort_unless(isset(self::PRODUCTS[$product]), 404);
        $cart = $request->session()->get('cart', []);
        $cart[$product] = min(99, ($cart[$product] ?? 0) + 1);
        $request->session()->put('cart', $cart);
        return back()->with('success', 'Добавлено в корзину.');
    }
    public function removeCart(Request $request, string $product)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product]);
        $request->session()->put('cart', $cart);
        return back()->with('success', 'Товар удалён.');
    }
    private function requireAdmin(): void { abort_unless(auth()->user()?->is_admin, 403); }
    public function admin()
    {
        $this->requireAdmin();
        return view('portal.admin', ['articles' => Article::latest()->get()]);
    }
    public function storeArticle(Request $request)
    {
        $this->requireAdmin();
        $data = $request->validate(['title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'in:Новость,Обновление'], 'body' => ['required', 'string', 'min:3', 'max:10000'],
            'source_url' => ['nullable', 'url', 'max:2048']]);
        Article::create($data + ['player_id' => auth()->id()]);
        return redirect()->route('admin')->with('success', 'Материал опубликован.');
    }
    public function deleteArticle(Article $article)
    {
        $this->requireAdmin();
        $article->delete();
        return back()->with('success', 'Материал удалён.');
    }
}
