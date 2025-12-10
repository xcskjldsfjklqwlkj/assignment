<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price Comparison Tool</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
</head>

<body class="bg-gray-50">
    <div id="app">
        <nav class="bg-blue-600 text-white p-4">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <h1 class="text-2xl font-bold">💰 Price Comparison Tool</h1>
                <div class="text-sm text-blue-100">
                    <span v-if="stats">{{ stats . products }} products • {{ stats . prices }} prices</span>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto p-8">
            <!-- Search Form -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h2 class="text-xl font-bold mb-4">🔍 Search Product</h2>
                <form @submit.prevent="searchProduct" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                            <input v-model="searchForm.name" type="text" placeholder="e.g., iPhone 15 Pro"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search URL (optional)</label>
                            <input v-model="searchForm.search_url" type="url" placeholder="https://example.com/product"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                        </div>
                    </div>
                    <button type="submit" :disabled="loading"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50 font-medium">
                        {{ loading ? '⏳ Searching...' : '🚀 Start Search' }}
                    </button>
                </form>
            </div>

            <!-- Products List -->
            <div v-if="products.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <div v-for="product in products" :key="product.id"
                    class="bg-white rounded-lg shadow hover:shadow-lg transition p-6 cursor-pointer"
                    @click="selectProduct(product)">
                    <h3 class="font-bold text-lg mb-2">{{ product . name }}</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <div v-if="product.prices.length > 0">
                            <span class="font-medium">Latest Prices:</span>
                            <div class="mt-1 space-y-1">
                                <div v-for="price in product.prices.slice(0, 1)" :key="price.id"
                                    class="flex justify-between">
                                    <span class="capitalize">{{ price . source }}:</span>
                                    <span class="font-bold text-green-600">${{ price . price }}</span>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-gray-400">No prices yet</div>
                    </div>
                    <div v-if="product.searchJobs.length > 0" class="mt-3 pt-3 border-t">
                        <div class="text-xs text-gray-500">
                            Job Status: <span
                                :class="getJobStatusClass(product.searchJobs[0].status)">{{ product . searchJobs[0] . status }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Selected Product Detail -->
            <div v-if="selectedProduct" class="bg-white rounded-lg shadow p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-3xl font-bold">{{ selectedProduct . name }}</h2>
                        <p v-if="selectedProduct.description" class="text-gray-600 mt-2">
                            {{ selectedProduct . description }}</p>
                    </div>
                    <button @click="selectedProduct = null" class="text-gray-400 hover:text-gray-600 text-2xl">
                        ✕
                    </button>
                </div>

                <!-- Price Comparison Table -->
                <div v-if="selectedProduct.prices.length > 0" class="mb-8">
                    <h3 class="text-xl font-bold mb-4">📊 Price Comparison</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Marketplace</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Price</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Availability</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Condition</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="price in selectedProduct.prices" :key="price.id"
                                    class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium capitalize text-blue-600">{{ price . source }}</td>
                                    <td class="px-4 py-3 font-bold text-lg text-green-600">${{ price . price }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ price . availability }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ price . condition }}</td>
                                    <td class="px-4 py-3 text-gray-500 text-sm">{{ formatDate(price . created_at) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Search Job Status -->
                <div v-if="selectedProduct.searchJobs.length > 0"
                    class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="font-bold mb-3">⚙️ Background Job Status</h3>
                    <div v-for="job in selectedProduct.searchJobs" :key="job.id" class="space-y-3">
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium">Progress:</span>
                                <span
                                    class="text-sm text-gray-600">{{ job . completed_sites }}/{{ job . total_sites }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                                    :style="{ width: (job.completed_sites / job.total_sites * 100) + '%' }"></div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-600">Status:</span>
                            <span :class="getJobStatusClass(job.status)"
                                class="px-3 py-1 rounded-full text-sm font-medium">
                                {{ job . status }}
                            </span>
                        </div>
                        <button @click="refreshJobStatus(job.id)"
                            class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                            🔄 Refresh Status
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="products.length === 0 && !loading" class="text-center py-12">
                <p class="text-gray-500 text-lg">No products yet. Search for a product to get started!</p>
            </div>

            <!-- Error Message -->
            <div v-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-700 mt-4">
                {{ error }}
            </div>
        </div>
    </div>

    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    products: [],
                    selectedProduct: null,
                    searchForm: {
                        name: '',
                        search_url: ''
                    },
                    loading: false,
                    error: null,
                    stats: null
                };
            },
            methods: {
                async searchProduct() {
                    this.loading = true;
                    this.error = null;
                    try {
                        const response = await axios.post('/api/products', this.searchForm);
                        // Reload products list
                        await this.loadProducts();
                        this.searchForm = { name: '', search_url: '' };
                    } catch (err) {
                        this.error = err.response?.data?.message || 'Error creating search job';
                    } finally {
                        this.loading = false;
                    }
                },
                async loadProducts() {
                    try {
                        const response = await axios.get('/api/products');
                        this.products = response.data;
                        this.stats = {
                            products: response.data.length,
                            prices: response.data.reduce((sum, p) => sum + p.prices.length, 0)
                        };
                    } catch (err) {
                        console.error('Error loading products:', err);
                    }
                },
                async refreshJobStatus(jobId) {
                    try {
                        const response = await axios.get(`/api/search-jobs/${jobId}/progress`);
                        // Update the job in selectedProduct
                        if (this.selectedProduct) {
                            const jobIndex = this.selectedProduct.searchJobs.findIndex(j => j.id === jobId);
                            if (jobIndex >= 0) {
                                // Reload full product to get updated prices too
                                await this.selectProduct(this.selectedProduct);
                            }
                        }
                    } catch (err) {
                        console.error('Error refreshing job status:', err);
                    }
                },
                selectProduct(product) {
                    this.selectedProduct = product;
                },
                formatDate(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
                },
                getJobStatusClass(status) {
                    const classes = {
                        'pending': 'bg-yellow-100 text-yellow-800',
                        'processing': 'bg-blue-100 text-blue-800',
                        'completed': 'bg-green-100 text-green-800',
                        'failed': 'bg-red-100 text-red-800'
                    };
                    return classes[status] || 'bg-gray-100 text-gray-800';
                }
            },
            mounted() {
                this.loadProducts();
                // Reload products every 5 seconds
                setInterval(() => this.loadProducts(), 5000);
            }
        }).mount('#app');
    </script>
</body>

</html>