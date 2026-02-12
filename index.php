<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Produkcyjny | Rejestracja</title>
    <style>
        :root {
            --border-color: #334155;
            --accent-blue: #2563eb;
            --accent-green: #16a34a;
            --accent-red: #dc2626;
            --bg-color: #f1f5f9;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            background: var(--bg-color); 
            display: flex; 
            justify-content: center; 
            align-items: flex-start; /* Formularz u góry, by listy rozwijały się w dół */
            min-height: 100vh; 
            margin: 0; 
            padding: 60px 20px; 
            box-sizing: border-box;
        }

        .main-container { 
            background: white; 
            padding: 40px; 
            border: 4px solid var(--border-color); 
            border-radius: 8px; 
            box-shadow: 12px 12px 0px #cbd5e1; 
            width: 100%; 
            max-width: 1250px; 
            position: relative;
            margin-bottom: 350px; /* Miejsce na długie listy wyboru */
        }

        .main-container::before { 
            content: " REJESTRACJA PRACY MASZYN "; 
            position: absolute; top: -18px; left: 30px; 
            background: var(--border-color); color: white; 
            font-size: 14px; font-weight: 900; padding: 4px 15px; 
            letter-spacing: 1px;
        }

        form { display: flex; flex-wrap: wrap; gap: 20px; align-items: end; }
        
        .input-group { flex: 1; min-width: 130px; display: flex; flex-direction: column; gap: 8px; }
        .input-group.wide { flex: 1.6; min-width: 240px; }

        label { font-weight: 900; font-size: 12px; text-transform: uppercase; color: var(--border-color); }

        input, select { 
            height: 55px; width: 100%; border: 3px solid var(--border-color); 
            border-radius: 6px; padding: 0 15px; font-size: 18px; 
            font-weight: 700; color: #000; background: #fff;
            transition: 0.2s; box-sizing: border-box; cursor: pointer;
        }

        /* Podświetlenie błędnych pól */
        .error-field { border-color: var(--accent-red) !important; background: #fef2f2 !important; }

        input:focus, select:focus { 
            border-color: var(--accent-blue); 
            background: #f0f7ff; 
            outline: none; 
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0px var(--border-color);
        }

        .actions-group { 
            width: 100%; display: flex; gap: 15px; 
            margin-top: 25px; border-top: 3px solid #e2e8f0; padding-top: 30px; 
        }

        .btn { 
            height: 60px; border: 3px solid var(--border-color); border-radius: 6px; 
            cursor: pointer; font-weight: 900; text-transform: uppercase; 
            font-size: 16px; display: flex; align-items: center; justify-content: center; 
            transition: 0.2s; text-decoration: none; flex: 1; 
            box-sizing: border-box; padding: 0; margin: 0; line-height: 1;
        }

        .btn-view { background: var(--accent-blue); color: white; flex: 1; }
        .btn-reset { background: #64748b; color: white; flex: 0.5; }
        .btn-save { background: var(--accent-green); color: white; flex: 2; }

        .btn:hover { transform: translate(-3px, -3px); box-shadow: 6px 6px 0px var(--border-color); }

        .status-popup {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            background: var(--accent-green); color: white; padding: 15px 30px; 
            border: 3px solid var(--border-color); font-weight: 900; 
            border-radius: 6px; box-shadow: 8px 8px 0px var(--border-color);
            z-index: 1000;
        }

        @media (max-width: 900px) {
            .input-group.wide { flex: 1; width: 100%; }
            .actions-group { flex-direction: column; }
        }
    </style>
</head>
<body>

<?php if(isset($_GET['status']) && $_GET['status'] == 'ok'): ?>
    <div class="status-popup">✅ DANE ZAPISANE POMYŚLNIE!</div>
<?php endif; ?>

<div class="main-container">
    <form id="prodForm" action="odbierz.php" method="POST" onsubmit="return validateForm()">
        <div class="input-group" style="flex: 0.7; min-width: 100px;">
            <label>Maszyna</label>
            <select name="nr_maszyny" required>
                <option value="" disabled selected>Wybierz...</option>
                <?php for($i=1;$i<=5;$i++) echo "<option value='$i'>NR $i</option>"; ?>
                <option value="A">NR A</option>
            </select>
        </div>

        <div class="input-group wide">
            <label>Operator</label>
            <select name="operator" required>
                <option value="" disabled selected>Wybierz...</option>
                <?php 
                if(file_exists('operatorzy.txt')) 
                    foreach(file('operatorzy.txt', 2|4) as $o) 
                        echo "<option value='".htmlspecialchars(trim($o))."'>".htmlspecialchars(trim($o))."</option>"; 
                ?>
            </select>
        </div>

        <div class="input-group">
            <label>Rozmiar</label>
            <select name="rozmiar" required>
                <option value="" disabled selected>Wybierz...</option>
                <?php 
                if(file_exists('rozmiary.txt')) 
                    foreach(file('rozmiary.txt', 2|4) as $r) 
                        echo "<option value='".htmlspecialchars(trim($r))."'>".htmlspecialchars(trim($r))."</option>"; 
                ?>
            </select>
        </div>

        <div class="input-group" style="flex: 0.8; min-width: 110px;">
            <label>Podkładka</label>
            <select name="podkladka" required>
                <option value="" disabled selected>Wybierz...</option>
                <option value="ZN">ZN</option>
                <option value="AL">AL</option>
                <option value="SS">SS</option>
            </select>
        </div>

        <div class="input-group">
            <label>Ilość (szt)</label>
            <input type="text" id="ilosc" name="ilosc" inputmode="numeric" required placeholder="0" autocomplete="off">
        </div>

        <div class="actions-group">
            <a href="podglad.php" class="btn btn-view">PODGLĄD DANYCH</a>
            <button type="reset" class="btn btn-reset">WYCZYŚĆ</button>
            <button type="submit" class="btn btn-save">ZAPISZ WYNIK</button>
        </div>
    </form>
</div>

<script>
    const iloscInput = document.getElementById('ilosc');
    const LIMIT_OSTRZEZENIA = 200000;

    // Formatowanie liczby w locie
    iloscInput.addEventListener('input', function(e) {
        let v = e.target.value.replace(/[^\d]/g, '');
        if (v) {
            e.target.value = new Intl.NumberFormat('pl-PL').format(v).replace(/\u00A0/g, ' ');
        }
        this.classList.remove('error-field');
    });

    // Walidacja przed wysłaniem
    function validateForm() {
        const iloscRaw = iloscInput.value.replace(/\s/g, '');
        const iloscVal = parseInt(iloscRaw);
        let valid = true;

        // 1. Sprawdzenie czy Ilość > 0
        if (!iloscRaw || iloscVal <= 0) {
            iloscInput.classList.add('error-field');
            alert("❌ BŁĄD: Ilość musi być większa niż 0!");
            return false;
        }

        // 2. Ostrzeżenie przy dużych ilościach
        if (iloscVal > LIMIT_OSTRZEZENIA) {
            const ok = confirm("⚠️ UWAGA: Wpisano bardzo dużą ilość (" + iloscInput.value + "). \nCzy na pewno dane są poprawne?");
            if (!ok) return false;
        }

        // 3. Sprawdzenie pól typu Select
        const selecty = document.querySelectorAll('select[required]');
        selecty.forEach(sel => {
            if (!sel.value) {
                sel.classList.add('error-field');
                valid = false;
            } else {
                sel.classList.remove('error-field');
            }
        });

        if (!valid) {
            alert("❌ BŁĄD: Uzupełnij wszystkie podświetlone pola!");
        }

        return valid;
    }

    // Ukrywanie statusu po 4 sek
    setTimeout(() => {
        const popup = document.querySelector('.status-popup');
        if(popup) popup.style.display = 'none';
    }, 4000);
</script>

</body>
</html>
