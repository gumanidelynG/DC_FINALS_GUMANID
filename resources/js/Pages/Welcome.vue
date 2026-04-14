<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="Online Auction - Premier Bidding Platform">
        <meta name="description" content="Join our premier online auction platform. Bid on unique items, antiques, and collectibles. Experience secure and exciting auctions." />
        <meta name="keywords" content="online auction, bidding, antiques, collectibles, auction platform" />
    </Head>
    
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1578632292335-df3abbb0d586?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80'); height: 100vh;">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            
            <div class="relative z-10 flex items-center justify-center h-screen">
                <div class="text-center text-white px-6">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6 animate-pulse">
                        Premium Online Auction
                    </h1>
                    <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                        Discover rare treasures and place your bids on exclusive items from around the world
                    </p>
                    <div class="space-x-4">
                        <Link 
                            v-if="canLogin" 
                            :href="route('login')" 
                            class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition-colors"
                        >
                            LOGIN
                        </Link>
                        <!-- <Link 
                            v-if="canRegister" 
                            :href="route('register')" 
                            class="bg-white hover:bg-gray-100 text-purple-900 font-bold py-3 px-8 rounded-lg text-lg transition-colors"
                        >
                            Create Account
                        </Link>
                        <Link 
                            :href="route('items.index')" 
                            class="border-2 border-white hover:bg-white hover:text-purple-900 text-white font-bold py-3 px-8 rounded-lg text-lg transition-colors"
                        >
                            Browse Auctions
                        </Link> -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-20 px-6">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-4xl font-bold text-center text-white mb-16">
                    Why Choose Our Auction Platform?
                </h2>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-8 text-white">
                        <div class="text-purple-400 text-4xl mb-4"></div>
                        <h3 class="text-2xl font-bold mb-4">Secure Bidding</h3>
                        <p class="text-gray-300">
                            Our platform ensures secure transactions and protects both buyers and sellers with advanced security measures.
                        </p>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-8 text-white">
                        <div class="text-purple-400 text-4xl mb-4"></div>
                        <h3 class="text-2xl font-bold mb-4">Real-time Updates</h3>
                        <p class="text-gray-300">
                            Get instant notifications on bids, auction updates, and winning alerts in real-time.
                        </p>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-8 text-white">
                        <div class="text-purple-400 text-4xl mb-4"></div>
                        <h3 class="text-2xl font-bold mb-4">Premium Items</h3>
                        <p class="text-gray-300">
                            Access exclusive collections of antiques, art, jewelry, and rare collectibles from verified sellers.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
