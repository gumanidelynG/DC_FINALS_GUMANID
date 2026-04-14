<template>
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" class="auction-logo">
        <!-- Auction Hammer/Gavel -->
        <g transform="translate(20,20)">
            <!-- Hammer handle -->
            <rect x="25" y="50" width="4" height="25" fill="#8B5CF6" rx="2"/>
            <!-- Hammer head -->
            <rect x="15" y="40" width="24" height="12" fill="#7C3AED" rx="2"/>
            <!-- Hammer striking surface -->
            <rect x="12" y="35" width="6" height="8" fill="#6D28D9" rx="1"/>
            <rect x="32" y="35" width="6" height="8" fill="#6D28D9" rx="1"/>
        </g>

        <!-- Auction podium/base -->
        <rect x="35" y="70" width="30" height="8" fill="#374151" rx="2"/>
        <rect x="40" y="65" width="20" height="8" fill="#4B5563" rx="2"/>

        <!-- Sound waves emanating from hammer strike -->
        <circle cx="45" cy="30" r="2" fill="#EF4444" opacity="0.8">
            <animate attributeName="r" values="2;8;2" dur="2s" repeatCount="indefinite"/>
            <animate attributeName="opacity" values="0.8;0;0.8" dur="2s" repeatCount="indefinite"/>
        </circle>
        <circle cx="45" cy="30" r="1" fill="#F97316" opacity="0.6">
            <animate attributeName="r" values="1;6;1" dur="1.5s" repeatCount="indefinite" begin="0.5s"/>
            <animate attributeName="opacity" values="0.6;0;0.6" dur="1.5s" repeatCount="indefinite" begin="0.5s"/>
        </circle>
    </svg>
</template>
