<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($title) ? $title . ' - ' : ''; ?>BarangApp
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">
    <?php if ($this->session->userdata('logged_in')): ?>
        <nav class="bg-white border-b border-gray-200 fixed z-30 w-full">
            <div class="px-3 py-3 lg:px-5 lg:pl-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center justify-start">
                        <a href="<?php echo base_url('dashboard'); ?>"
                            class="text-xl font-bold flex items-center lg:ml-2.5">
                            <span class="self-center whitespace-nowrap text-blue-600">BarangApp</span>
                        </a>
                    </div>
                    <div class="flex items-center">
                        <div class="hidden md:flex items-center space-x-4">
                            <a href="<?php echo base_url('dashboard'); ?>"
                                class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md font-medium <?php echo $this->uri->segment(1) == 'dashboard' ? 'text-blue-600' : ''; ?>">Dashboard</a>
                            <a href="<?php echo base_url('barang'); ?>"
                                class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md font-medium <?php echo $this->uri->segment(1) == 'barang' ? 'text-blue-600' : ''; ?>">Barang</a>
                        </div>
                        <div class="ml-4 flex items-center">
                            <span class="text-sm font-medium text-gray-700 mr-4">Hi,
                                <?php echo $this->session->userdata('username'); ?>
                            </span>
                            <a href="<?php echo base_url('auth/logout'); ?>"
                                class="text-sm bg-red-50 text-red-600 px-4 py-2 rounded-lg font-semibold hover:bg-red-100 transition-colors">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <div class="pt-16">
        <?php endif; ?>
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">