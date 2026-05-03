<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
    </head>
    <body>
        Home Page

        <div>
            <?php if (isset($message)) : ?>
                <span><?= $message ?></span>
            <?php endif ?>
        </div>

        <form action="/" method="post" enctype="multipart/form-data">
            <input type="file" name="transactions">
            <button type="submit">Upload</button>
        </form>
    </body>
</html>
