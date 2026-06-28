<?php

$theme = $_SESSION['theme'] ?? 'dark';
$ui = [

    'dark' => [
        'body' => 'bg-[#070B14] text-white',
        'card' => 'backdrop-blur-xl bg-white/5 border border-white/10',
        'button' => 'bg-white/5 border border-white/10 hover:bg-white/10',
        'muted' => 'text-white/40',
        'footer' => 'text-white/30',
        'contact' => 'bg-white/5 border border-white/10 text-blue-300',
        'glow1' => 'bg-blue-500/20',
        'glow2' => 'bg-purple-500/10'
    ],

    'light' => [
        'body' => 'bg-gray-100 text-gray-900',
        'card' => 'bg-white border border-gray-200 shadow-lg',
        'button' => 'bg-white border border-gray-300 hover:bg-gray-100',
        'muted' => 'text-gray-500',
        'footer' => 'text-gray-400',
        'contact' => 'bg-gray-50 border border-gray-200 text-blue-600',
        'glow1' => 'bg-blue-300/20',
        'glow2' => 'bg-indigo-300/20'
    ]

];