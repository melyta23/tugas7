</table>

<h2>Do While Loop</h2>
<table border='1'>
    <tr>
        <th>NO</th>
        <th>NAMA</th>
    </tr>
    <?php
    $i = 1;
    do {
        echo "
        <tr>
            <td>".$i."</td>
            <td>mely".$i."</td>
        </tr>";
        $i++;
    } while ($i <= 5);
    ?>
</table>
