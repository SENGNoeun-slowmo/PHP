<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>categpry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"> <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<style>
    .box-upl {
        width: 50%;
        background-color: lightslategrey;
        margin: auto;
        border-radius: 4px;
        box-sizing: border-box;
        box-shadow: 1px 1px 5px 0px gray;
        padding: 10px;
        overflow: hidden;
        margin-top: 10px;
    }

    .box-list {
        width: 100%;
        float: left;
        display: block;
        padding: 10px;
        overflow: hidden;
        border-radius: 4px;

    }

    label {
        width: 100%;
        float: left;
        border-radius: 4px;

    }

    button {
        float: right;
        background-color: red;
        padding: 10px;
        border-radius: 4px;
        margin-bottom: 10px;

    }

    .box-file{
         width: 150px;
         height: 150px;
         float: left;
         border: 1px solid #ccc;
         background-image: url('photo.jpg');  
         background-repeat:no-repeat;  
         background-size: cover;   

    }
    .box-file input[type="file"] {
        opacity: 0;
        /* position: absolute; */
        width: 100%;
        height: 100%;
        cursor: pointer;

    }

    img {
        width: 150px;
        height: 150px;
        float: left;
    }
    /* HTML:  */
    .loader {
        width: 100px;
        display: grid;
        background: radial-gradient(farthest-side, #fff 98%, #0000) center/30px 100% no-repeat;
        --mask:
            radial-gradient(12px at left 15px top 50%, #0000 95%, #000),
            radial-gradient(12px at center, #0000 95%, #000),
            radial-gradient(12px at right 15px top 50%, #0000 95%, #000);
        -webkit-mask: var(--mask);
        mask: var(--mask);
        -webkit-mask-composite: source-in;
        mask-composite: intersect;
        animation: l2 1s infinite alternate;
    }

    .loader:before,
    .loader:after {
        content: "";
        grid-area: 1/1;
        height: 30px;
        aspect-ratio: 1;
        background: #fff;
        border-radius: 50%;
    }

    .loader:after {
        margin-left: auto;
    }
    @keyframes l2 {
        to {
              width: 50px;
        }
    }
</style>
<?php
$cn = new mysqli("localhost", "root", "", "testphp");
// Auto ID
$id = 1;
$sql = "SELECT id FROM category ORDER BY id DESC LIMIT 1";
$res = $cn->query($sql);
if ($res->num_rows > 0) {
    $row = $res->fetch_array();
    $id = $row[0] + 1;
} ?>

<body>
        <div class="box-upl">
            <form enctype="multipart/form-data" id="uploadForm">
                <label>ID</label><input type="text" name="txt-id" value="<?php echo $id; ?>" class="box-list">
                <label>Name</label><input type="text" name="txt-name" class="box-list">
                <label>Price</label><input type="text" name="txt-price" class="box-list">
                <label for="">Status</label>
                <select name="txt-status" id="" class="box-list">
                    <option value="1">1</option>
                    <option value="2">2</option>
                </select>
                <label for="">Photo</label>
                <div class="box-file">
                <input type="file" name="txt-photo" class=" " id="file-upload">  
            <!-- //<img src="photo.jpg" alt=""> -->
                 
                </div>
                <button type="button" id="post-data"> <i class="bi bi-download"> </i>Save</button>
            </form>
        </div>
</body>
<script>
    $(document).ready(function() {
        $('#post-data').click(function() { // Event triggered on click
            var ethis = $(this);
            var Parent = ethis.closest('#uploadForm'); // Get the closest form element
            var name = Parent.find('input[name="txt-name"]');
            var price = Parent.find('input[name="txt-price"]');
            var status = Parent.find('select[name="txt-status"]');
            var id = Parent.find('input[name="txt-id"]');
            // Basic validation
            if (name.val() == '') {
                alert("Please input name");
                name.focus();
                return;
            }if (price.val() == '') {
                alert("Please input price");
                price.focus();
                return;
            }
            var form = $('#uploadForm')[0]; // Get form element
            var formData = new FormData(form); // Create FormData object
            $.ajax({
                url: 'savecategory.php',
                type: 'POST',
                data: formData,
                contentType: false,
                cache: false,
                processData: false,
                dataType:'json',
                beforeSend: function() {

                },
                success: function(data) {
                id.val(data.id + 1);
                name.val('');
                price.val('');
                },
                error: function(xhr, status, error) {
                        
                }
            });
        });
    });
</script>

</html>