<h3>UPLOAD</h3>

<form action="index.php?page=2" method="POST" enctype="multipart/form-data">
    <div class="form-group mb-3 py-3">
        <label for="img_file"> Upload image from your device</label>
        <input type="file" id="img_file" name="img_file" accept="image/*">
        <input type="hidden" name="MAX_FILE_SIZE" value="3145728">
    </div>
    <button type="submit" class="btn btn-primary" name="upld_btn">Load</button>
</form>

<?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = uploadFile('img_file');
    if (is_array($result)) {
        $list = "<ul class='col-6' style='color:red;'>";
        foreach ($errors as $err) {
            $list .= "<li>$err</li>";
        }
        $list .= "</ul>";
        echo $list;
    } else
        echo "<p class='mt-3 container col-6' sryle='color:green;'>$result</p>";
}