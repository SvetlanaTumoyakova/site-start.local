<?
function regUser(string $name, string $email, string $pass, string $pass_conf): array
{
    $errors = [];

    $name = trim(htmlentities($name));
    $email = trim(htmlentities($email));
    $pass = trim(htmlentities($pass));
    $pass_conf = trim(htmlentities($pass_conf));

    $errors = validate($name, $email, $pass, $pass_conf);

    $users = 'pages/users.txt';
    $file = fopen($users, "a+");

    if (empty($errors)) {
        while (!feof($file)) {
            $line = fgets($file);
            $readedName = substr($line, 0, strpos($line, ":"));

            if ($readedName == $name) {
                $errors[] = "This user name is already used";
                break;
            }
        }
    }

    if (empty($errors)) {
        $line = $name . ":" . password_hash($pass, PASSWORD_DEFAULT) . ":" . $email . "\r\n";
        fwrite($file, $line);
    }

    fclose($file);

    return $errors;
}

function validate(string $name, string $email, string $pass, string $pass_conf): array
{
    $errors = [];

    if (empty($name) || empty($email) || empty($pass) || empty($pass_conf)) {
        $errors[] = "All fields are required";
    }

    // if (emailExists($email)) {
    //     $errors[] = "Email is already registered";
    // }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }


    if ($pass != $pass_conf) {
        $errors[] = "Passwords do not math";
    }

    if (len($name) < 3 || len($name) > 15) {
        $errors[] = "Login name must be more than 3 characters and less than 15";
    }
    if (len($pass) < 3 || len($pass) > 30) {
        $errors[] = "Login name must be more than 3 characters and less than 30";
    }

    return $errors;
}

function dump($data): void
{
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
}

function dd($data): never
{
    dump($data);
    die;
}

function len(string $str): int
{
    return mb_strlen(string: $str, encoding: 'UTF-8');
}

function uploadFile(string $name): array|string
{
    $errors = [];

    if ($_FILES[$name]['error'] != 0) {
        $errors[] = "Error: $_FILES[$name]['error']";
        return $errors;
    }

    if (is_uploaded_file($_FILES[$name]['tmp_name'])) {
        if (move_uploaded_file($_FILES[$name]['tmp_name'], 'images/' . $_FILES[$name]['name'])) {
            $errors = "File uploaded successfully";
        } else
            $errors[] = "File not uploaded";
    } else
        $errors[] = "File not uploaded";

    return $errors;
}