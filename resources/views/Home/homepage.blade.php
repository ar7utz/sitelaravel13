@extends('Layouts.app')

@section('title', 'HomePage')

@section('content')
<div class="bg-gray-50">
    <!-- Header com logo e hora -->
    <div class="bg-white shadow-sm sticky top-0 z-50">
        <div class="px-5 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-extrabold text-orange-600">FOOD KING</h1>
                    <p class="text-xs text-gray-500 mt-1">Cardápio Digital</p>
                </div>
                <div class="text-right">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-clock text-orange-500 text-sm"></i>
                        <span class="text-sm font-semibold text-gray-700" id="currentTime">20:50</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Aberto até 23:00</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Categorias - Scroll horizontal -->
    <div class="bg-white border-b border-gray-100 sticky top-[72px] z-40">
        <div class="overflow-x-auto scrollbar-hide px-4 py-3">
            <div class="flex gap-2 min-w-max">
                <button onclick="filterCategory('lanches')" class="category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 bg-orange-500 text-white border border-orange-500" data-category="lanches">
                    <i class="fas fa-burger mr-2"></i>Lanches
                </button>
                <button onclick="filterCategory('pizzas')" class="category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 bg-gray-100 text-gray-700 border border-transparent" data-category="pizzas">
                    <i class="fas fa-pizza-slice mr-2"></i>Pizzas
                </button>
                <button onclick="filterCategory('bebidas')" class="category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 bg-gray-100 text-gray-700 border border-transparent" data-category="bebidas">
                    <i class="fas fa-glass-martini-alt mr-2"></i>Bebidas
                </button>
                <button onclick="filterCategory('sobremesas')" class="category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 bg-gray-100 text-gray-700 border border-transparent" data-category="sobremesas">
                    <i class="fas fa-ice-cream mr-2"></i>Sobremesas
                </button>
                <button onclick="filterCategory('especiais')" class="category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 bg-gray-100 text-gray-700 border border-transparent" data-category="especiais">
                    <i class="fas fa-star mr-2"></i>Especiais
                </button>
            </div>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <main class="pb-24 px-4 pt-4">
        <!-- Seção Lanches -->
        <div id="lanches" class="category-section">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-burger text-orange-500 mr-2"></i>Lanches
                </h2>
                <span class="text-xs text-gray-400">6 itens</span>
            </div>

            <div class="space-y-3">
                <!-- X-Bacon -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-lg font-bold text-gray-800">X-Bacon</h3>
                                <span class="bg-orange-100 text-orange-600 text-xs px-2 py-1 rounded-full">Popular</span>
                            </div>
                            <p class="text-sm text-gray-500 mb-2 leading-relaxed">
                                Pão redondo, carne de hambúrguer, bacon, presunto, queijo, maionese temperada, batata palha, ketchup e mostarda.
                            </p>
                            <div class="flex items-center gap-3">
                                <span class="text-xl font-bold text-orange-600">R$ 17,00</span>
                                <span class="text-xs text-gray-400 line-through">R$ 19,90</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-hamburger text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('X-Bacon', 17.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <!-- X-Cheddar -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">X-Cheddar</h3>
                            <p class="text-sm text-gray-500 mb-2 leading-relaxed">
                                Pão redondo, carne de hambúrguer, bacon, cheddar, presunto, queijo, alface, milho, tomate, maionese temperada, batata palha, ketchup e mostarda.
                            </p>
                            <span class="text-xl font-bold text-orange-600">R$ 19,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-cheese text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('X-Cheddar', 19.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <!-- X-Frango -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">X-Frango</h3>
                            <p class="text-sm text-gray-500 mb-2 leading-relaxed">
                                Pão redondo, frango desfiado, presunto, queijo, alface, milho, tomate, maionese temperada, batata palha, ketchup e mostarda.
                            </p>
                            <span class="text-xl font-bold text-orange-600">R$ 18,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-drumstick-bite text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('X-Frango', 18.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <!-- X-Tudo -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">X-Tudo</h3>
                            <p class="text-sm text-gray-500 mb-2 leading-relaxed">
                                Pão redondo, 2 carnes de hambúrguer, bacon, ovo, presunto, queijo, alface, tomate, milho, maionese temperada, batata palha.
                            </p>
                            <span class="text-xl font-bold text-orange-600">R$ 25,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-crown text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('X-Tudo', 25.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>
            </div>
        </div>

        <!-- Seção Pizzas -->
        <div id="pizzas" class="category-section hidden">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-pizza-slice text-orange-500 mr-2"></i>Pizzas
                </h2>
                <span class="text-xs text-gray-400">5 itens</span>
            </div>

            <div class="space-y-3">
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Pizza Margherita</h3>
                            <p class="text-sm text-gray-500 mb-2">Molho de tomate, mussarela, manjericão fresco e azeite.</p>
                            <span class="text-xl font-bold text-orange-600">R$ 35,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-pizza-slice text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Pizza Margherita', 35.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Pizza Calabresa</h3>
                            <p class="text-sm text-gray-500 mb-2">Molho de tomate, mussarela, calabresa fatiada, cebola e azeitonas.</p>
                            <span class="text-xl font-bold text-orange-600">R$ 38,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-pepper-hot text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Pizza Calabresa', 38.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Pizza Portuguesa</h3>
                            <p class="text-sm text-gray-500 mb-2">Molho de tomate, mussarela, presunto, ovo, cebola, ervilha e azeitonas.</p>
                            <span class="text-xl font-bold text-orange-600">R$ 40,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-yellow-500 to-red-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-egg text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Pizza Portuguesa', 40.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>
            </div>
        </div>

        <!-- Seção Bebidas -->
        <div id="bebidas" class="category-section hidden">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-glass-martini-alt text-orange-500 mr-2"></i>Bebidas
                </h2>
                <span class="text-xs text-gray-400">4 itens</span>
            </div>

            <div class="space-y-3">
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Coca-Cola</h3>
                            <p class="text-sm text-gray-500 mb-2">Coca-Cola lata 355ml - Gelada e refrescante</p>
                            <span class="text-xl font-bold text-orange-600">R$ 6,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-red-600 to-red-700 rounded-xl flex items-center justify-center">
                                <i class="fas fa-wine-bottle text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Coca-Cola', 6.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Guaraná Antarctica</h3>
                            <p class="text-sm text-gray-500 mb-2">Guaraná lata 350ml - O sabor original</p>
                            <span class="text-xl font-bold text-orange-600">R$ 6,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-green-600 to-green-700 rounded-xl flex items-center justify-center">
                                <i class="fas fa-glass-whiskey text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Guaraná Antarctica', 6.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Suco Natural</h3>
                            <p class="text-sm text-gray-500 mb-2">Laranja, limão, maracujá ou abacaxi - 500ml</p>
                            <span class="text-xl font-bold text-orange-600">R$ 8,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-apple-alt text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Suco Natural', 8.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>
            </div>
        </div>

        <!-- Seção Sobremesas -->
        <div id="sobremesas" class="category-section hidden">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-ice-cream text-orange-500 mr-2"></i>Sobremesas
                </h2>
                <span class="text-xs text-gray-400">3 itens</span>
            </div>

            <div class="space-y-3">
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Petit Gateau</h3>
                            <p class="text-sm text-gray-500 mb-2">Bolo de chocolate com recheio quente, acompanhado de sorvete de creme</p>
                            <span class="text-xl font-bold text-orange-600">R$ 15,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-brown-500 to-brown-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-cake-candles text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Petit Gateau', 15.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-4 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Suspira ou a Limeña</h3>
                            <p class="text-sm text-gray-500 mb-2">Pasta muito típica peruana que tem uma base doce maravilhosa</p>
                            <span class="text-xl font-bold text-orange-600">R$ 12,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-purple-400 to-pink-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-candy-cane text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Suspira a Limeña', 12.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>
            </div>
        </div>

        <!-- Seção Especiais -->
        <div id="especiais" class="category-section hidden">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-star text-orange-500 mr-2"></i>Especiais
                </h2>
                <span class="text-xs text-gray-400">2 itens</span>
            </div>

            <div class="space-y-3">
                <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-2xl shadow-sm p-4 border-2 border-orange-200 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-lg font-bold text-gray-800">Barriaga Happy</h3>
                                <span class="bg-orange-500 text-white text-xs px-2 py-1 rounded-full">Destaque</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">Combo especial com hambúrguer artesanal, batata frita e bebida</p>
                            <div class="flex items-center gap-3">
                                <span class="text-xl font-bold text-orange-600">R$ 32,00</span>
                                <span class="text-xs text-gray-400 line-through">R$ 39,90</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-crown text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Barriaga Happy', 32.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>

                <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-2xl shadow-sm p-4 border-2 border-orange-200 menu-item">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">Hamburguesa Royal a la Cubana</h3>
                            <p class="text-sm text-gray-600 mb-2">Hambúrguer com cebola, tomate, alface, queijo especial e molho da casa</p>
                            <span class="text-xl font-bold text-orange-600">R$ 28,00</span>
                        </div>
                        <div class="ml-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-flag-checkered text-white text-3xl"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="addToCart('Hamburguesa Royal a la Cubana', 28.00)" class="mt-3 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Adicionar ao pedido
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Carrinho Flutuante (Footer) -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg p-4 transform transition-transform duration-300" id="cartFooter">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Seu pedido</p>
                <p class="text-lg font-bold text-gray-800" id="cartTotal">R$ 0,00</p>
            </div>
            <div class="flex gap-3">
                <button onclick="clearCart()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl font-semibold text-sm hover:bg-gray-200 transition">
                    <i class="fas fa-trash-alt mr-1"></i>Limpar
                </button>
                <button onclick="viewCart()" class="px-6 py-2 bg-orange-500 text-white rounded-xl font-semibold hover:bg-orange-600 transition flex items-center gap-2">
                    <i class="fas fa-shopping-cart"></i>
                    Ver Carrinho
                    <span id="cartCount" class="bg-white text-orange-600 rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold">0</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal do Carrinho -->
    <div id="cartModal" class="fixed inset-0 bg-black/50 z-50 hidden items-end justify-center opacity-0 transition-opacity duration-300">
        <div id="cartPanel" class="bg-white w-full max-w-md rounded-t-3xl max-h-[80vh] overflow-y-auto translate-y-full opacity-0 transition-all duration-300">
            <div class="sticky top-0 bg-white border-b border-gray-200 p-5 rounded-t-3xl">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-shopping-cart text-orange-500 mr-2"></i>Seu Pedido
                    </h3>
                    <button onclick="closeCartModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
            </div>
            <div id="cartItems" class="p-5 space-y-3">
                <!-- Itens do carrinho serão inseridos aqui -->
            </div>
            <div class="sticky bottom-0 bg-white border-t border-gray-200 p-5">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-gray-600">Total:</span>
                    <span class="text-2xl font-bold text-orange-600" id="modalCartTotal">R$ 0,00</span>
                </div>
                <button onclick="checkout()" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition flex items-center justify-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    Confirmar Pedido
                </button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        // Atualizar hora atual
        function updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('currentTime').textContent = `${hours}:${minutes}`;
        }
        updateTime();
        setInterval(updateTime, 60000);

        // Função para filtrar categorias
        function filterCategory(category) {
            // Esconder todas as seções
            document.querySelectorAll('.category-section').forEach(section => {
                section.classList.add('hidden');
            });

            // Mostrar a seção selecionada
            document.getElementById(category).classList.remove('hidden');

            // Atualizar estilo dos botões
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('bg-orange-500', 'text-white', 'border-orange-500');
                btn.classList.add('bg-gray-100', 'text-gray-700', 'border-transparent');

                if(btn.getAttribute('data-category') === category) {
                    btn.classList.remove('bg-gray-100', 'text-gray-700', 'border-transparent');
                    btn.classList.add('bg-orange-500', 'text-white', 'border-orange-500');
                }
            });

            animateMenuItems(category);
        }

        // Animar itens visiveis da categoria selecionada
        function animateMenuItems(category) {
            const section = document.getElementById(category);
            if(!section) return;

            section.querySelectorAll('.menu-item').forEach((item, index) => {
                item.classList.add('opacity-0', 'translate-y-4', 'transition-all', 'duration-300');

                setTimeout(() => {
                    item.classList.remove('opacity-0', 'translate-y-4');
                    item.classList.add('opacity-100', 'translate-y-0');
                }, 70 * index);
            });
        }

        // Adicionar ao carrinho
        function addToCart(name, price) {
            const existingItem = cart.find(item => item.name === name);

            if(existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ name, price, quantity: 1 });
            }

            updateCartUI();

            // Animação de feedback
            const btn = event.target.closest('button');
            if(btn) {
                btn.classList.add('scale-95');
                setTimeout(() => btn.classList.remove('scale-95'), 200);
            }

            // Mostrar notificação simples
            showToast(`${name} adicionado ao carrinho!`);
        }

        // Remover do carrinho
        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartUI();
        }

        // Atualizar quantidade
        function updateQuantity(index, delta) {
            if(cart[index]) {
                cart[index].quantity += delta;
                if(cart[index].quantity <= 0) {
                    cart.splice(index, 1);
                }
                updateCartUI();
            }
        }

        // Atualizar interface do carrinho
        function updateCartUI() {
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const itemCount = cart.reduce((sum, item) => sum + item.quantity, 0);

            document.getElementById('cartTotal').textContent = `R$ ${total.toFixed(2)}`;
            document.getElementById('cartCount').textContent = itemCount;

            // Atualizar modal se estiver aberto
            const modal = document.getElementById('cartModal');
            if(modal.classList.contains('flex')) {
                renderCartModal();
            }
        }

        // Renderizar carrinho no modal
        function renderCartModal() {
            const cartItemsDiv = document.getElementById('cartItems');
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            if(cart.length === 0) {
                cartItemsDiv.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-shopping-cart text-5xl text-gray-300 mb-3"></i>
                        <p class="text-gray-400">Seu carrinho está vazio</p>
                    </div>
                `;
            } else {
                cartItemsDiv.innerHTML = cart.map((item, index) => `
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">${item.name}</p>
                            <p class="text-orange-600 font-bold">R$ ${item.price.toFixed(2)}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <button onclick="updateQuantity(${index}, -1)" class="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300 transition">-</button>
                            <span class="font-semibold w-8 text-center">${item.quantity}</span>
                            <button onclick="updateQuantity(${index}, 1)" class="w-8 h-8 bg-orange-500 text-white rounded-full hover:bg-orange-600 transition">+</button>
                            <button onclick="removeFromCart(${index})" class="text-red-500 hover:text-red-600">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                `).join('');
            }

            document.getElementById('modalCartTotal').textContent = `R$ ${total.toFixed(2)}`;
        }

        // Limpar carrinho
        function clearCart() {
            if(cart.length > 0 && confirm('Deseja limpar todo o carrinho?')) {
                cart = [];
                updateCartUI();
                showToast('Carrinho limpo com sucesso!');
            }
        }

        // Ver carrinho
        function viewCart() {
            renderCartModal();
            const modal = document.getElementById('cartModal');
            const panel = document.getElementById('cartPanel');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                panel.classList.remove('translate-y-full', 'opacity-0');
                panel.classList.add('translate-y-0', 'opacity-100');
            });
        }

        // Fechar modal
        function closeCartModal() {
            const modal = document.getElementById('cartModal');
            const panel = document.getElementById('cartPanel');

            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            panel.classList.remove('translate-y-0', 'opacity-100');
            panel.classList.add('translate-y-full', 'opacity-0');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        // Checkout
        function checkout() {
            if(cart.length === 0) {
                alert('Seu carrinho está vazio!');
                return;
            }

            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            alert(`Pedido confirmado! Total: R$ ${total.toFixed(2)}\n\nItens:\n${cart.map(item => `${item.quantity}x ${item.name} - R$ ${(item.price * item.quantity).toFixed(2)}`).join('\n')}\n\nAguardamos você! 🍔`);

            // Aqui você pode integrar com Laravel para salvar no banco de dados
            cart = [];
            updateCartUI();
            closeCartModal();
        }

        // Toast notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-24 left-4 right-4 bg-gray-800 text-white text-center py-3 px-4 rounded-xl shadow-lg z-50 opacity-0 translate-y-2 transition-all duration-300';
            toast.textContent = message;
            document.body.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.remove('opacity-0', 'translate-y-2');
                toast.classList.add('opacity-100', 'translate-y-0');
            });

            setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-2');

                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 2700);
        }

        // Inicializar com a primeira categoria
        filterCategory('lanches');
    </script>
</div>

@endsection
