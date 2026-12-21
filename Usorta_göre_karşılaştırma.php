<?php if ($siralamaKontrol): ?>
    <p>♡ Kabarcık sıralama ve usort sonuçları aynıdır.</p>
<?php else: ?>
    <p>Sıralama sonuçları farklıdır!</p>
<?php endif; ?>


<div class="filtre-grup">
    <label for="siralama">Fiyata Göre Sırala</label>

    <select name="siralama" id="siralama">

        <option value="artan"
            <?= $seciliSiralama === "artan" ? "selected" : "" ?>>
            Ucuzdan Pahalıya
        </option>

        <option value="azalan"
            <?= $seciliSiralama === "azalan" ? "selected" : "" ?>>
            Pahalıdan Ucuza
        </option>

    </select>
</div>
