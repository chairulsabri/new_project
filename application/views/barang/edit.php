<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Edit Barang</h2>
        <p class="text-gray-500">Perbarui data inventaris barang Anda.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <?php echo validation_errors('<div class="mb-4 p-3 bg-red-50 text-red-600 text-sm rounded-lg border border-red-100">', '</div>'); ?>

        <form action="<?php echo base_url('barang/update'); ?>" method="POST" class="space-y-6">
            <input type="hidden" name="id" value="<?php echo $barang->id; ?>">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Barang</label>
                <input type="text" name="nama_barang"
                    value="<?php echo set_value('nama_barang', $barang->nama_barang); ?>"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none"
                    placeholder="Contoh: MacBook Pro 2023" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori Barang</label>
                <select name="kategori"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none appearance-none"
                    required>
                    <option value="">Pilih Kategori</option>
                    <option value="Smartphone" <?php echo set_select('kategori', 'Smartphone', $barang->kategori == 'Smartphone'); ?>>Smartphone</option>
                    <option value="Notebook" <?php echo set_select('kategori', 'Notebook', $barang->kategori == 'Notebook'); ?>>Notebook</option>
                    <option value="Keyboard" <?php echo set_select('kategori', 'Keyboard', $barang->kategori == 'Keyboard'); ?>>Keyboard</option>
                    <option value="Mouse" <?php echo set_select('kategori', 'Mouse', $barang->kategori == 'Mouse'); ?>>Mouse</option>
                    <option value="Hardisk" <?php echo set_select('kategori', 'Hardisk', $barang->kategori == 'Hardisk'); ?>>Hardisk</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" value="<?php echo set_value('harga', $barang->harga); ?>"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none"
                        placeholder="0" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Pembelian</label>
                    <input type="date" name="tanggal_pembelian"
                        value="<?php echo set_value('tanggal_pembelian', $barang->tanggal_pembelian); ?>"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none"
                        required>
                </div>
            </div>

            <div class="flex items-center space-x-4 pt-4">
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-blue-100 transition-all">
                    Update Barang
                </button>
                <a href="<?php echo base_url('barang'); ?>"
                    class="px-6 py-3 bg-gray-50 text-gray-600 font-semibold rounded-xl hover:bg-gray-100 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>