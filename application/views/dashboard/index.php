<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Dashboard</h2>
    <p class="text-gray-500">Ringkasan total nilai barang per kategori.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php
    $categories = ['Smartphone', 'Notebook', 'Keyboard', 'Mouse', 'Hardisk'];
    foreach ($categories as $cat):
        $found = false;
        $total = 0;
        foreach ($totals as $t) {
            if ($t->kategori == $cat) {
                $total = $t->total;
                $found = true;
                break;
            }
        }
        ?>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center space-x-4 mb-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-700">
                    <?php echo $cat; ?>
                </h3>
            </div>
            <div class="flex justify-between items-end">
                <div>
                    <p class="text-3xl font-bold text-gray-900">Rp
                        <?php echo number_format($total, 2, ',', '.'); ?>
                    </p>
                    <p class="text-sm text-gray-400 mt-1">Total Nilai</p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>