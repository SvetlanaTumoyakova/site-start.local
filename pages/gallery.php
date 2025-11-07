<h3>GALLERY</h3>
<p>Choose extension to show images</p>

<form action="index.php?page=3" method="POST">
    <select name="ext">
        <?
        $path = "images/";
        if ($dir = opendir($path)) {
            $ext_arr = [];
            while ($fname = readdir($dir)) {
                $ext = substr($fname, strrpos($fname, "."));
                if (!in_array($ext, $ext_arr)) {
                    $ext_arr[] = $ext;
                    echo "<option>$ext</option>";
                }
            }
            closedir($dir);
        }
        ?>
    </select>
</form>

<?
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $ext = htmlspecialchars($_POST["ext"]);

    $files_arr = glob("images/*$ext");
    ?>
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Galery content</h3>
        </div>
        <? foreach ($files_arr as $file): ?>
            <a href="<?= $file ?>">
                <img src="<?= $file ?>" alt="<?= $file ?>" class="img-polaroid" height="100px">
            </a>
        <? endforeach ?>
    </div>
<? }

