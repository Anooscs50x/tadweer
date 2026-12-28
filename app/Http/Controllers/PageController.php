<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * صفحات الواجهة العامة ببيانات تجريبية من config/demo.php.
 * بعد مرحلة Models تُستبدل الدوال الخاصة أدناه باستعلامات Eloquent.
 */
class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'materials' => $this->materials()->take(4),
            'wanted' => $this->wanted()->take(3),
            'categories' => $this->categories(),
            'cities' => $this->cities(),
        ]);
    }

    public function materialsIndex(Request $request)
    {
        $word = trim((string) $request->query('q', ''));

        $materials = $this->materials()
            ->when($word !== '', fn ($c) => $c->filter(
                fn ($m) => str_contains("{$m->title} {$m->description} {$m->category->name}", $word)
            ))
            ->when($request->query('city'), fn ($c, $v) => $c->where('address.city.id', (int) $v))
            ->when($request->query('category'), fn ($c, $v) => $c->where('category.id', (int) $v))
            ->when($request->query('offer'), fn ($c, $v) => $c->where('offer_type', $v))
            ->when($request->query('condition'), fn ($c, $v) => $c->where('item_condition', $v));

        return view('materials.index', [
            'materials' => $materials->values(),
            'categories' => $this->categories(),
            'cities' => $this->cities(),
        ]);
    }

    public function materialShow(int $id)
    {
        $material = $this->materials()->firstWhere('id', $id);
        abort_if($material === null, 404);

        return view('materials.show', [
            'material' => $material,
            'similar' => $this->materials()
                ->where('category.id', $material->category->id)
                ->where('id', '!=', $id)->take(3),
        ]);
    }

    public function materialCreate()
    {
        return view('materials.create', [
            'categories' => $this->categories(),
            'cities' => $this->cities(),
        ]);
    }

    public function wantedIndex()
    {
        return view('wanted.index', [
            'wanted' => $this->wanted(),
            'categories' => $this->categories(),
            'cities' => $this->cities(),
        ]);
    }

    public function assistant()
    {
        return view('assistant', [
            'cities' => $this->cities(),
            'items' => $this->materials()->map(fn ($m) => [
                'title' => $m->title,
                'size' => $m->dimensions,
                'price' => $m->price,
                'donation' => $m->offer_type === 'donation',
                'category' => $m->category->id,
                'city' => $m->address->city->name,
                'url' => route('materials.show', $m->id),
            ])->values(),
        ]);
    }

    private function cities(): Collection
    {
        return collect(config('demo.cities'))->map(fn ($c) => (object) $c);
    }

    private function categories(): Collection
    {
        return collect(config('demo.categories'))->map(fn ($c) => (object) $c);
    }

    private function materials(): Collection
    {
        return collect(config('demo.materials'))->map(fn ($m, $i) => (object) [
            'id' => $i + 1,
            'category' => $this->categories()->firstWhere('id', $m[0]),
            'address' => (object) ['city' => $this->cities()->firstWhere('id', $m[1]), 'district' => $m[10]],
            'title' => $m[2],
            'dimensions' => $m[3],
            'description' => $m[4],
            'item_condition' => $m[5],
            'quantity' => $m[6],
            'unit' => $m[7],
            'offer_type' => $m[8],
            'price' => $m[9],
            'user' => (object) ['name' => $m[11]],
        ]);
    }

    private function wanted(): Collection
    {
        return collect(config('demo.wanted'))->map(fn ($w, $i) => (object) [
            'id' => $i + 1,
            'category' => $this->categories()->firstWhere('id', $w[0]),
            'city' => $this->cities()->firstWhere('id', $w[1]),
            'title' => $w[2],
            'quantity' => $w[3],
            'since' => $w[4],
        ]);
    }
}
