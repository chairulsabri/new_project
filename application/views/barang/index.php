<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Daftar Barang</h2>
        <p class="text-gray-500">Kelola data inventaris barang Anda.</p>
    </div>
    <a href="<?php echo base_url('barang/add'); ?>"
        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl shadow-lg shadow-blue-100 transition-all flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Barang
    </a>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg">
        <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Barang</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal Beli</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($barang)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada data barang.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($barang as $b): ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <?php echo $b->nama_barang; ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold">
                                <?php echo $b->kategori; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-700">Rp
                            <?php echo number_format($b->harga, 0, ',', '.'); ?>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            <?php echo date('d M Y', strtotime($b->tanggal_pembelian)); ?>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="<?php echo base_url('barang/edit/' . $b->id); ?>"
                                class="inline-flex p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors"
                                title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </a>
                            <a href="<?php echo base_url('barang/delete/' . $b->id); ?>"
                                class="inline-flex p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>