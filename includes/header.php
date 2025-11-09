<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santé Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50">
    <nav class="bg-green-600 text-white">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold">Santé Shop</a>
                
                <div class="flex items-center space-x-4">
                    <form action="products.php" method="GET" class="flex">
                        <input type="text" name="search" 
                               class="px-4 py-2 rounded-l text-black" 
                               placeholder="Rechercher...">
                        <button type="submit" 
                                class="bg-green-700 px-4 py-2 rounded-r hover:bg-green-800">
                            Rechercher
                        </button>
                    </form>
                    
                    <a href="cart.php" class="hover:text-green-200">
                        Panier (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : '0'; ?>)
                    </a>
                    
                    <?php if(isLoggedIn()): ?>
                        <?php if(isAdmin()): ?>
                            <a href="admin/index.php" class="hover:text-green-200">Admin</a>
                        <?php endif; ?>
                        <a href="logout.php" class="hover:text-green-200">Déconnexion</a>
                    <?php else: ?>
                        <a href="login.php" class="hover:text-green-200">Connexion</a>
                        <a href="register.php" class="hover:text-green-200">Inscription</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>