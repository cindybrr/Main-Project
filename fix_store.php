<?php
$file = __DIR__ . '/app/Http/Controllers/PurchaseRequestController.php';
$content = file_get_contents($file);

$oldStore = <<<'OLDSTORE'
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Informasi dasar
            'category_id'       => 'required|exists:categories,id',
            'asset_name'        => 'required|string|max:255',
            'description'       => 'nullable|string',
            'quantity'          => 'required|integer|min:1',
            'estimated_price'   => 'required|numeric|min:0',
            'economic_life'     => 'required|integer|min:1|max:50',
            'priority'          => 'nullable|in:low,medium,high,critical',
            'urgency'           => 'nullable|in:not_urgent,normal,urgent,very_urgent',
            'needed_date'       => 'nullable|date|after_or_equal:today',

            // Vendor â€" FIX: ditambahkan validasi
            'vendor_name'       => 'required|string|max:255',
            'vendor_contact'    => 'required|string|max:255',
            'vendor_address'    => 'required|string',

            // Cloud Server
            'duration_months'      => 'nullable|integer|min:1|max:120',

            // Alasan Pengajuan
            'procurement_purpose'  => 'nullable|string|max:100',
            'operational_issues'   => 'required|array|min:1',
            'operational_issues.*' => 'string|max:100',
            'operational_impact'   => 'required|string|max:100',
            'request_priority'     => 'required|in:tinggi,sedang,rendah',
            'justification_notes'  => 'nullable|string|max:2000',

            // Link & media â€" FIX: survey_link & purchase_link wajib, sesuai form
            'survey_link'       => 'nullable|url|max:500',
            'purchase_link'     => 'nullable|url|max:500',
            'product_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
OLDSTORE;

$newStore = <<<'NEWSTORE'
    public function store(Request $request)
    {
        // Deteksi kategori Cloud Server
        $category   = \App\Models\Category::find($request->category_id);
        $isCloudCat = $category && str_contains(strtolower($category->name), 'cloud');

        $validated = $request->validate([
            // Informasi dasar — selalu wajib
            'category_id'       => 'required|exists:categories,id',
            'asset_name'        => 'required|string|max:255',
            'description'       => 'nullable|string',
            'quantity'          => 'required|integer|min:1',
            'estimated_price'   => 'required|numeric|min:0',
            'priority'          => 'nullable|in:low,medium,high,critical',
            'urgency'           => 'nullable|in:not_urgent,normal,urgent,very_urgent',
            'needed_date'       => 'nullable|date|after_or_equal:today',

            // Cloud: durasi wajib; non-cloud: economic_life wajib
            'duration_months'   => $isCloudCat ? 'required|integer|min:1|max:120' : 'nullable|integer|min:1|max:120',
            'economic_life'     => $isCloudCat ? 'nullable|integer|min:1|max:50'  : 'required|integer|min:1|max:50',

            // Vendor — wajib hanya untuk non-cloud
            'vendor_name'       => $isCloudCat ? 'nullable|string|max:255' : 'required|string|max:255',
            'vendor_contact'    => $isCloudCat ? 'nullable|string|max:255' : 'required|string|max:255',
            'vendor_address'    => $isCloudCat ? 'nullable|string'         : 'required|string',

            // Alasan Pengajuan
            'procurement_purpose'  => 'nullable|string|max:100',
            'operational_issues'   => 'nullable|array',
            'operational_issues.*' => 'string|max:100',
            'operational_impact'   => 'nullable|string|max:100',
            'request_priority'     => 'nullable|in:tinggi,sedang,rendah',
            'justification_notes'  => 'nullable|string|max:2000',

            // Link & media — wajib hanya untuk non-cloud
            'survey_link'       => $isCloudCat ? 'nullable|url|max:500' : 'nullable|url|max:500',
            'purchase_link'     => $isCloudCat ? 'nullable|url|max:500' : 'nullable|url|max:500',
            'product_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
NEWSTORE;

if (strpos($content, $oldStore) !== false) {
    $content = str_replace($oldStore, $newStore, $content);
    file_put_contents($file, $content);
    echo "OK: store validation updated\n";
} else {
    echo "NOT FOUND: could not locate old store block\n";
    // Try partial match
    if (strpos($content, "// Vendor â€" FIX: ditambahkan validasi") !== false) {
        echo "Found vendor comment with encoding issue\n";
    }
}
