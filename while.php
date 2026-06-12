<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สูตรคูณ - While Loop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light min-vh-100">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 d-flex flex-column">
                
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center py-4">
                        <h1 class="card-title text-primary mb-3 fw-bold display-5">งานที่ 2 ภูมิพัฒน์ จุลนัน Bit.2/5 เลขที่ 15</h1>
                        <a href="index.php" class="btn btn-outline-secondary btn-lg px-4 py-2 fs-4">For Loop</a>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body py-4 px-4">
                        <form action="" method="GET">
                            <div class="mb-4">
                                <label for="num" class="form-label fs-3 fw-bold mb-3">เลขแม่สูตรคูณ</label>
                                <input type="number" class="form-control form-control-lg fs-3 py-3" name="num" id="num" placeholder="กรอกตัวเลขที่ต้องการ" required value="<?php echo isset($_GET['num']) ? $_GET['num'] : ''; ?>">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3 fs-3 fw-bold">คำนวณ</button>
                        </form>
                    </div>
                </div>

                <?php
                if(isset($_GET["num"])){
                    $num = $_GET["num"];
                    
                    echo '<div class="card shadow-sm border-success mb-4 flex-grow-1 d-flex flex-column">';
                    echo '  <div class="card-header bg-success text-white fw-bold text-center fs-2 py-3">';
                    echo "      สูตรคูณแม่ " . $num;
                    echo '  </div>';
                    
                    echo '  <div class="card-body text-center fs-2 lh-lg fw-semibold py-4 flex-grow-1 overflow-auto">';
                    
                   
                    $i = 1; 
                    while($i <= 12){ 
                        echo $num . " x " . $i . " = " . ($num * $i) . "<br>";
                        $i++; 
                    }
                    
                    echo '  </div>';
                    echo '</div>';
                }
                ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>