<?php
$selectedType = $filters['type'] ?? '';
$selectedCategory = $filters['category'] ?? '';
$keyword = $filters['keyword'] ?? '';
$city = $filters['city'] ?? '';

require_once '../partials/header.php';

/**
 * Static demo posts (used when DB is empty)
 */
$staticPosts = [
    [
        'id' => 0,
        'type' => 'lost',
        'category' => 'Wallet',
        'city' => 'Casablanca',
        'location_text' => 'Maarif',
        'description' => 'Black leather wallet lost near a coffee shop.',
        'created_at' => '2 hours ago'
    ],
    [
        'id' => 0,
        'type' => 'found',
        'category' => 'Phone',
        'city' => 'Rabat',
        'location_text' => 'Agdal',
        'description' => 'Found an iPhone near the tram station.',
        'created_at' => 'Yesterday'
    ]
];

$displayPosts = !empty($posts) ? $posts : $staticPosts;
?>

<!-- HERO SECTION -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 to-blue-700 p-8 mb-10 text-white">
    <div class="max-w-2xl">
        <h1 class="text-3xl font-bold mb-2">Lost & Found Platform</h1>
        <p class="text-slate-200">
            Report lost items, declare found objects, and help people recover their belongings.
        </p>
    </div>
    <div class="absolute -right-16 -bottom-16 w-56 h-56 bg-white/10 rounded-full"></div>
</div>

<!-- FILTERS -->
<div class="bg-white/80 backdrop-blur rounded-2xl shadow-lg border border-slate-200 mb-10">
    <div class="p-6">
        <form method="get" action="/" class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Keyword</label>
                <input type="text" name="keyword"
                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    value="<?php echo htmlspecialchars($keyword); ?>"
                    placeholder="Search description or location">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Type</label>
                <select name="type"
                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">All</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?php echo $type; ?>" <?php echo $type === $selectedType ? 'selected' : ''; ?>>
                            <?php echo ucfirst($type); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <select name="category"
                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">All</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category; ?>" <?php echo $category === $selectedCategory ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-slate-700 mb-1">City</label>
                <input type="text" name="city"
                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    value="<?php echo htmlspecialchars($city); ?>"
                    placeholder="Casablanca">
            </div>

            <div class="md:col-span-12 flex flex-wrap gap-3 mt-2">
                <button
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                    🔍 Search
                </button>
                <a href="/"
                    class="inline-flex items-center px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                    Clear
                </a>
            </div>
        </form>
    </div>
</div>

<!-- POSTS -->
<?php if (empty($displayPosts)): ?>
    <div class="rounded-xl border border-blue-200 bg-blue-50 text-blue-700 px-4 py-3">
        No active posts found.
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <?php foreach ($displayPosts as $post): ?>
            <div class="group bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg transition">

                <!-- Image placeholder -->
                <div class="h-40 bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                    <span class="text-slate-400 text-sm">No image</span>
                </div>

                <div class="p-5">
                    <div class="flex justify-between items-center mb-2">
                        <span
                            class="px-3 py-1 rounded-full text-xs font-semibold
                            <?php echo $post['type'] === 'lost'
                                ? 'bg-red-100 text-red-700'
                                : 'bg-green-100 text-green-700'; ?>">
                            <?php echo strtoupper($post['type']); ?>
                        </span>

                        <small class="text-slate-400 text-xs">
                            <?php echo htmlspecialchars($post['created_at']); ?>
                        </small>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800 mb-1">
                        <?php echo htmlspecialchars($post['category']); ?>
                    </h3>

                    <p class="text-sm text-slate-500 mb-2">
                        📍 <?php echo htmlspecialchars($post['city']); ?>
                        – <?php echo htmlspecialchars($post['location_text']); ?>
                    </p>

                    <p class="text-slate-700 text-sm overflow-hidden">
                        <?php echo htmlspecialchars($post['description']); ?>
                    </p>

                    <?php if ($post['id'] !== 0): ?>
                        <a href="/posts/<?php echo $post['id']; ?>"
                            class="inline-flex items-center mt-4 text-blue-600 font-semibold group-hover:gap-2 transition">
                            View details →
                        </a>
                    <?php else: ?>
                        <span class="inline-block mt-4 text-slate-400 text-sm">
                            Demo post
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</html>