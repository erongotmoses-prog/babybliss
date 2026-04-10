<?php

function getProductImagePath($imageName, $productName = '') {
    $imageName = trim((string)$imageName);
    if ($imageName === '') {
        $imageName = '';
    }

    $possiblePaths = [];
    if ($imageName !== '') {
        if (strpos($imageName, '/') !== false || strpos($imageName, '\\') !== false) {
            $normalized = str_replace('\\', '/', $imageName);
            $normalized = ltrim($normalized, '/');
            $possiblePaths[] = $normalized;
            $possiblePaths[] = 'images/' . basename($normalized);
            $possiblePaths[] = 'assets/images/products/' . basename($normalized);
            $possiblePaths[] = 'assets/images/' . basename($normalized);
        } else {
            $possiblePaths[] = 'images/' . $imageName;
            $possiblePaths[] = 'assets/images/products/' . $imageName;
            $possiblePaths[] = 'assets/images/' . $imageName;
        }
    }

    $fallbackByProductName = [
        'Newborn Cotton Bodysuit' => 'clothing/Newborn Cotton Bodysuit.jpg',
        'Short Sleeve Baby Romper' => 'clothing/Short Sleeve Baby Romper.jpg',
        'Long Sleeve Baby Romper' => 'clothing/Long Sleeve Baby Romper.JPEG',
        'Baby Pajama Set (2pcs)' => 'clothing/Baby Pajama Set (2pcs.jpg',
        'Baby Winter Jacket' => 'clothing/baby winter jacket.JPEG',
        'Baby Denim Overall' => 'clothing/Baby Denim.jpg',
        'Baby Girl Floral Dress' => 'clothing/Baby Girl Floral Dress.jpg',
        'Plush Teddy Bear (Large)' => 'toys/Plush Teddy Bear (Large).jpg',
        'Plush Teddy Bear (Small)' => 'toys/Plush Teddy Bear (Small).jpg',
        'Baby Bodysuit (3-pack)' => 'clothing/Baby Bodysuit (3-pack).jpg',
        'Baby Rattle Toy' => 'toys/Baby Rattle Toy.jpg',
        'So Soft Fabric Softener 750ml' => 'bath-care/So Soft Fabric Softener 750ml.jpg',
        'Mortein Doom 180ml' => 'bath-care/Mortein Doom 180ml.jpg',
        'Domestic Toilet Cleaner 500ml' => 'bath-care/Domestic Toilet Cleaner 500ml.jpg',
        'Baby Bottle Set (3pcs)' => 'feeding/Baby Bottle Set.jpg',
        'Silicone Baby Spoon Set' => 'feeding/Silicone Baby Spoon Set.jpg',
        'Baby Shampoo & Body Wash' => 'bath-care/Baby Shampoo & Body Wash.jpg',
        'Baby Bath Tub' => 'bath-care/Baby Bath Tub.jpg',
        'Convertible Crib' => 'nursery/Convertible Crib.JPEG',
        'Baby Play Mat' => 'nursery/Baby Play Mat.jpg',
        'Silicone Baby Bib' => 'feeding/Silicone Baby Bib.jpg',
        'Teething Ring Set' => 'toys/Teething Ring Set.jpg',
        'Sippy Cup' => 'feeding/Sippy Cup.jpg',
        'Baby_Nappy' => 'essentials/Baby_Nappy.jpg',
    ];

    if ($productName !== '') {
        $productName = trim($productName);
        if (isset($fallbackByProductName[$productName])) {
            $possiblePaths[] = 'images/' . $fallbackByProductName[$productName];
        }
    }

    $rootDir = realpath(__DIR__ . '/../');
    foreach ($possiblePaths as $path) {
        if ($path === '') {
            continue;
        }
        $candidate = $rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
        if (file_exists($candidate)) {
            return str_replace('\\', '/', $path);
        }
    }

    $placeholderCandidates = ['images/placeholder.png', 'images/placeholder.jpg'];
    foreach ($placeholderCandidates as $placeholderPath) {
        if (file_exists($rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $placeholderPath))) {
            return $placeholderPath;
        }
    }

    return 'images/' . basename($imageName ?: 'placeholder.png');
}

function productImageUrl($imageName, $productName = '') {
    $path = getProductImagePath($imageName, $productName);
    $parts = explode('/', $path);
    $parts = array_map('rawurlencode', $parts);
    return SITE_URL . implode('/', $parts);
}

function imageUrl($relativePath) {
    $relativePath = trim((string)$relativePath);
    $parts = explode('/', $relativePath);
    $parts = array_map('rawurlencode', $parts);
    return SITE_URL . implode('/', $parts);
}
