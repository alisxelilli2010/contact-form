<div style="width:90%; margin:auto;">
    <h2 style="margin-bottom: 20px;">Məlumatlar</h2>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Ad</th>
            <th>Soyad</th>
            <th>Email</th>
            <th>Mesaj</th>
            <th>Oxunma</th>
            <th>Əməliyyat</th>
        </tr>

        <?php foreach ($data as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row["name"]) ?></td>
                <td><?= htmlspecialchars($row["lastname"]) ?></td>
                <td><?= htmlspecialchars($row["email"]) ?></td>
                <td><?= htmlspecialchars($row["message"]) ?></td>
                <td><?= $row["read"] ? "Oxunmuş" : "Oxunmamış" ?></td>

                <td>
                    <a href="?read=<?= $row["id"] ?>">[Read]</a>
                    <a href="?delete=<?= $row["id"] ?>">[Sil]</a>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
</div>
