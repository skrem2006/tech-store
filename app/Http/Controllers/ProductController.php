<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function products(): array
    {
        return [
            1 => [
                'name' => 'سماعة بلوتوث لاسلكية',
                'category' => 'audio',
                'category_name' => 'صوتيات',
                'brand' => 'SoundCore',
                'price' => 35,
                'stock' => 14,
                'description' => 'سماعة لاسلكية بجودة صوت عالية وعزل للضوضاء مع بطارية تدوم حتى 24 ساعة.',
            ],
            2 => [
                'name' => 'ساعة ذكية رياضية',
                'category' => 'smart',
                'category_name' => 'أجهزة ذكية',
                'brand' => 'Xiaomi',
                'price' => 85,
                'stock' => 9,
                'description' => 'ساعة ذكية بشاشة AMOLED مقاومة للماء لمتابعة النشاط الرياضي ومعدل ضربات القلب.',
            ],
            3 => [
                'name' => 'شاحن متنقل 10000mAh',
                'category' => 'accessories',
                'category_name' => 'إكسسوارات',
                'brand' => 'Anker',
                'price' => 25,
                'stock' => 22,
                'description' => 'بطارية متنقلة تدعم الشحن السريع بتصميم مدمج وخفيف الوزن مناسب للسفر.',
            ],
            4 => [
                'name' => 'لوحة مفاتيح ميكانيكية',
                'category' => 'accessories',
                'category_name' => 'إكسسوارات',
                'brand' => 'Logitech',
                'price' => 110,
                'stock' => 6,
                'description' => 'لوحة مفاتيح ميكانيكية بإضاءة خلفية مريحة للكتابة والبرمجة لساعات طويلة.',
            ],
            5 => [
                'name' => 'مكبر صوت محمول مقاوم للماء',
                'category' => 'audio',
                'category_name' => 'صوتيات',
                'brand' => 'JBL',
                'price' => 45,
                'stock' => 11,
                'description' => 'مكبر صوت محمول بصوت نقي وقوي مع مقاومة للماء والغبار للاستخدام الخارجي.',
            ],
            6 => [
                'name' => 'جهاز لوحي للدراسة والعمل',
                'category' => 'smart',
                'category_name' => 'أجهزة ذكية',
                'brand' => 'Samsung',
                'price' => 195,
                'stock' => 4,
                'description' => 'جهاز لوحي بشاشة 11 بوصة عالية الدقة مع قلم إلكتروني مخصص لتدوين الملاحظات.',
            ],
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('products.index', [
            'products' => $this->products(),
            'currentCategory' => null,
        ]);
    }

    public function category(string $name)
    {
        $filtered = array_filter($this->products(), function ($product) use ($name) {
            return $product['category'] === $name;
        });

        return view('products.index', [
            'products' => $filtered,
            'currentCategory' => $name,
        ]);
    }

    public function dashboard()
    {
        $products = $this->products();

        $offersCount = count(array_filter($products, function ($product) {
            return $product['price'] < 50;
        }));

        $totalStock = array_sum(array_column($products, 'stock'));

        return view('admin.dashboard', [
            'productsCount' => count($products),
            'offersCount' => $offersCount,
            'totalStock' => $totalStock,
        ]);
    }

    public function adminProducts()
    {
        return view('admin.products', [
            'products' => $this->products(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products = $this->products();

        if (! isset($products[$id])) {
            abort(404);
        }

        return view('products.show', [
            'id' => $id,
            'product' => $products[$id],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
