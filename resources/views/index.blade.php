<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price Comparison Tool</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        #app {
            max-width: 1200px;
            margin: 0 auto;
        }

        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .content {
            padding: 40px;
        }

        .search-section {
            margin-bottom: 40px;
        }

        .input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        input[type="text"] {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }

        button {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .product-card {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s;
        }

        .product-card:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }

        .product-card h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .product-card .status {
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.85em;
            margin-bottom: 15px;
            display: inline-block;
        }

        .status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status.processing {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status.completed {
            background: #d4edda;
            color: #155724;
        }

        .status.failed {
            background: #f8d7da;
            color: #721c24;
        }

        .prices-table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
            font-size: 0.9em;
        }

        .prices-table th,
        .prices-table td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .prices-table th {
            background: #f5f5f5;
            font-weight: 600;
        }

        .price-cell {
            color: #667eea;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-small {
            padding: 8px 12px;
            font-size: 0.85em;
        }

        .btn-delete {
            background: #dc3545;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 10px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 4px;
            transition: width 0.3s;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
    </style>
</head>

<body>
    @verbatim
        <div id="app">
            <div class="container">
                <div class="header">
                    <h1>💰 Price Comparison Tool</h1>
                    <p>Compare product prices across Amazon, eBay, Facebook Marketplace, and Temu</p>
                </div>

                <div class="content">
                    <div v-if="successMessage" class="success-message">{{ successMessage }}</div>
                    <div v-if="errorMessage" class="error-message">{{ errorMessage }}</div>

                    <div class="search-section">
                        <h2 style="margin-bottom: 20px; color: #333;">Search for a Product</h2>
                        <div class="input-group">
                            <input v-model="newProduct" type="text"
                                placeholder="Enter product name (e.g., 'iPhone 15', 'Gaming Laptop')"
                                @keyup.enter="addProduct">
                            <button @click="addProduct" :disabled="isSearching || !newProduct.trim()">
                                <span v-if="isSearching" class="loading"></span>
                                <span v-else>Search Prices</span>
                            </button>
                        </div>
                    </div>

                    <h2 style="margin-bottom: 20px; color: #333;">Recent Searches</h2>

                    <div v-if="products.length === 0" class="empty-state">
                        <p>No products searched yet. Enter a product name above to get started!</p>
                    </div>

                    <div v-else class="products-grid">
                        <div v-for="product in products" :key="product.id" class="product-card">
                            <h3>{{ product . name }}</h3>

                            <div v-if="product.searchJobs && product.searchJobs.length > 0">
                                <span class="status" :class="product.searchJobs[0].status">
                                    {{ product . searchJobs[0] . status . toUpperCase() }}
                                </span>
                                <div v-if="product.searchJobs[0].status === 'processing'">
                                    <p style="font-size: 0.85em; margin-top: 8px;">
                                        Sites checked:
                                        {{ product . searchJobs[0] . completed_sites }}/{{ product . searchJobs[0] . total_sites }}
                                    </p>
                                    <div class="progress-bar">
                                        <div class="progress-fill"
                                            :style="{ width: getProgressPercentage(product.searchJobs[0]) + '%' }"></div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="product.prices && product.prices.length > 0">
                                <table class="prices-table">
                                    <thead>
                                        <tr>
                                            <th>Source</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="price in product.prices" :key="price.id">
                                            <td><strong>{{ capitalizeSource(price . source) }}</strong></td>
                                            <td class="price-cell">${{ formatPrice(price . price) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="action-buttons">
                                <button class="btn-small btn-delete" @click="deleteProduct(product.id)">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endverbatim

    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    products: [],
                    newProduct: '',
                    isSearching: false,
                    errorMessage: '',
                    successMessage: '',
                    apiBase: '/api',
                    pollTimer: null
                };
            },

            methods: {
                async addProduct() {
                    if (!this.newProduct.trim()) return;

                    this.isSearching = true;
                    this.errorMessage = '';
                    this.successMessage = '';

                    try {
                        const response = await axios.post(`${this.apiBase}/products`, {
                            name: this.newProduct,
                        });

                        this.products.unshift(response.data.product);
                        this.newProduct = '';
                        this.successMessage = `Searching for prices for "${response.data.product.name}"...`;

                        setTimeout(() => {
                            this.successMessage = '';
                        }, 3000);

                        // Poll for updates
                        this.pollForUpdates(response.data.search_job.id);
                    } catch (error) {
                        this.errorMessage = error.response?.data?.message || 'Failed to create search. Please try again.';
                    } finally {
                        this.isSearching = false;
                    }
                },

                async deleteProduct(id) {
                    if (!confirm('Are you sure you want to delete this product?')) return;

                    try {
                        await axios.delete(`${this.apiBase}/products/${id}`);
                        this.products = this.products.filter(p => p.id !== id);
                        this.successMessage = 'Product deleted successfully.';
                        setTimeout(() => {
                            this.successMessage = '';
                        }, 3000);
                    } catch (error) {
                        this.errorMessage = 'Failed to delete product.';
                    }
                },

                async pollForUpdates(searchJobId) {
                    // Poll every 2 seconds for up to 30 seconds
                    let attempts = 0;
                    const maxAttempts = 15;

                    const interval = setInterval(async () => {
                        attempts++;

                        try {
                            const response = await axios.get(`${this.apiBase}/search-jobs/${searchJobId}/progress`);
                            const jobData = response.data;

                            // Update the product in the list
                            const productIndex = this.products.findIndex(p =>
                                p.searchJobs && p.searchJobs[0]?.id === searchJobId
                            );

                            if (productIndex !== -1) {
                                this.products[productIndex].searchJobs[0] = jobData;

                                // Refresh full product data if completed
                                if (jobData.status === 'completed' || jobData.status === 'failed') {
                                    this.fetchProductDetails(this.products[productIndex].id);
                                }
                            }

                            if (jobData.status === 'completed' || jobData.status === 'failed' || attempts >= maxAttempts) {
                                clearInterval(interval);
                            }
                        } catch (error) {
                            console.error('Error polling updates:', error);
                            if (attempts >= maxAttempts) {
                                clearInterval(interval);
                            }
                        }
                    }, 2000);
                },

                async fetchProductDetails(productId) {
                    try {
                        const response = await axios.get(`${this.apiBase}/products/${productId}`);
                        const productIndex = this.products.findIndex(p => p.id === productId);
                        if (productIndex !== -1) {
                            this.products[productIndex] = response.data;
                        }
                    } catch (error) {
                        console.error('Error fetching product details:', error);
                    }
                },

                formatPrice(price) {
                    return parseFloat(price).toFixed(2);
                },

                capitalizeSource(source) {
                    return source.charAt(0).toUpperCase() + source.slice(1);
                },

                getProgressPercentage(searchJob) {
                    return searchJob.total_sites > 0
                        ? Math.round((searchJob.completed_sites / searchJob.total_sites) * 100)
                        : 0;
                },

                async fetchProducts() {
                    try {
                        const response = await axios.get(`${this.apiBase}/products`);
                        this.products = response.data;
                    } catch (error) {
                        console.error('Error fetching products:', error);
                    }
                }
            },

            mounted() {
                this.fetchProducts();
                this.pollTimer = setInterval(() => this.fetchProducts(), 5000);
            },

            beforeUnmount() {
                if (this.pollTimer) {
                    clearInterval(this.pollTimer);
                }
            },
        }).mount('#app');
    </script>
</body>

</html>