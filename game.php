<?php

function createDeck($numPairs = 12) {
    $deck = [];
    for ($i = 0; $i < $numPairs; $i++) {
        $deck[] = "Card " . ($i + 1);
        $deck[] = "Card " . ($i + 1);
    }
    shuffle($deck);
    return $deck;
}

// Fungsi untuk membuat papan (grid 4x6 untuk 24 kartu)
function createBoard($deck) {
    $board = [];
    for ($i = 0; $i < 4; $i++) {
        $board[] = array_slice($deck, $i * 6, 6);
    }
    return $board;
}

// Fungsi untuk menampilkan papan (menyembunyikan kartu yang belum terlihat)
function displayBoard($board, $revealed) {
    for ($i = 0; $i < 4; $i++) {
        $rowDisplay = [];
        for ($j = 0; $j < 6; $j++) {
            if ($revealed[$i][$j]) {
                $rowDisplay[] = $board[$i][$j];
            } else {
                $rowDisplay[] = "[?]"; // Kartu tersembunyi
            }
        }
        echo implode(" ", $rowDisplay) . "\n";
    }
    echo "\n";
}

// Fungsi untuk menghitung probabilitas (sederhana: berdasarkan kartu yang sudah terlihat)
function calculateProbability($board, $revealed, $targetCard) {
    $totalHidden = 0;
    $matchingHidden = 0;
    for ($i = 0; $i < 4; $i++) {
        for ($j = 0; $j < 6; $j++) {
            if (!$revealed[$i][$j]) {
                $totalHidden++;
                if ($board[$i][$j] == $targetCard) {
                    $matchingHidden++;
                }
            }
        }
    }
    if ($totalHidden == 0) {
        return 0.0;
    }
    return $matchingHidden / $totalHidden;
}

// Fungsi utama permainan
function playGame() {
    $deck = createDeck(12); // 12 pasangan, 24 kartu
    $board = createBoard($deck);
    $revealed = array_fill(0, 4, array_fill(0, 6, false)); // Track kartu yang sudah terlihat
    $scores = ["Player A" => 0, "Player B" => 0];
    $currentPlayer = "Player A";
    
    echo "Selamat datang di Permainan Kartu Pasangan Probabilitas!\n";
    echo "Papan: 4x6 grid. Kartu tersembunyi ditandai [?].\n";
    echo "Ingat kartu yang sudah terlihat untuk menghitung probabilitas.\n\n";
    
    while (true) {
        // Cek apakah semua kartu sudah terlihat
        $allRevealed = true;
        foreach ($revealed as $row) {
            if (in_array(false, $row)) {
                $allRevealed = false;
                break;
            }
        }
        if ($allRevealed) break;
        
        displayBoard($board, $revealed);
        echo "Giliran $currentPlayer. Skor: A={$scores['Player A']}, B={$scores['Player B']}\n";
        
        // Pilih kartu pertama
        while (true) {
            $row1 = (int) readline("Masukkan baris kartu pertama (0-3): ");
            $col1 = (int) readline("Masukkan kolom kartu pertama (0-5): ");
            if ($row1 >= 0 && $row1 < 4 && $col1 >= 0 && $col1 < 6 && !$revealed[$row1][$col1]) {
                break;
            } else {
                echo "Posisi tidak valid atau sudah terlihat.\n";
            }
        }
        
        $card1 = $board[$row1][$col1];
        $revealed[$row1][$col1] = true;
        displayBoard($board, $revealed);
        
        // Hitung probabilitas untuk kartu pasangan (opsional, untuk edukasi)
        $prob = calculateProbability($board, $revealed, $card1);
        echo "Probabilitas kartu pasangan '$card1' di kartu tersisa: " . number_format($prob, 2) . "\n";
        
        // Pilih kartu kedua
        while (true) {
            $row2 = (int) readline("Masukkan baris kartu kedua (0-3): ");
            $col2 = (int) readline("Masukkan kolom kartu kedua (0-5): ");
            if ($row2 >= 0 && $row2 < 4 && $col2 >= 0 && $col2 < 6 && !$revealed[$row2][$col2] && !($row2 == $row1 && $col2 == $col1)) {
                break;
            } else {
                echo "Posisi tidak valid, sudah terlihat, atau sama dengan kartu pertama.\n";
            }
        }
        
        $card2 = $board[$row2][$col2];
        $revealed[$row2][$col2] = true;
        displayBoard($board, $revealed);
        
        // Cek pasangan
        if ($card1 == $card2) {
            echo "Pasangan cocok! $currentPlayer mendapat 1 poin.\n";
            $scores[$currentPlayer]++;
            // Kartu tetap terlihat
        } else {
            echo "Tidak cocok. Kartu dibalik kembali.\n";
            $revealed[$row1][$col1] = false;
            $revealed[$row2][$col2] = false;
            // Ganti pemain
            $currentPlayer = ($currentPlayer == "Player A") ? "Player B" : "Player A";
        }
        
        echo "\n";
    }
    
    // Tentukan pemenang
    if ($scores["Player A"] > $scores["Player B"]) {
        echo "Player A menang!\n";
    } elseif ($scores["Player B"] > $scores["Player A"]) {
        echo "Player B menang!\n";
    } else {
        echo "Seri!\n";
    }
}

// Jalankan permainan
playGame();
?>
