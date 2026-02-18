

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="containder">
        <div class="upl">
            <form action="save.php" method="post" enctype="move_uploaded_file">
            <label for="">Id</label><input type="text" name="txt-id" class="box-list">
            <label for="">Name</label><input type="text" name="txt-name" class="box-list">
            <label for="">Status</label><select name="txt-status" id="">
                <option value="1">1</option>
                <option value="2">2</option>
            </select>
            <label for="">Price</label><input type="text" name="txt-price" class="box-list">
            <label for="">IPtoto</label><input type="file" name="txt-photo" class="box-list">
            <input type="submit" value="Save" name="submit">Save
            </form>
        </div>

    </div>
</body>
</html>
