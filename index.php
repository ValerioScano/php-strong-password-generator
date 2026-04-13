<?php 
session_start(); 
require_once "logic.php"; 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strong-pwd-generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <header>
        <div class="text-center my-5">
            <h1>Il tuo generatore di password forti!</h1>
        </div>    
    </header>

    <main> 
        <div class="container ">
        <form action="./resultpage.php" method="GET">
                <div class="my-2">
                    <label for="length">Lunghezza password:</label>
                    <input type="number" id="length" name="length" min="8" max="16">
                    
                </div>
                
                <div class="my-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name= "uppercase" value="true" id="checkDefault">
                        <label class="form-check-label" for="checkDefault">
                            Lettere maiuscole
                        </label>
                    </div>
                </div>
                
                <div class="my-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name= "lowercase" value="true" id="checkChecked">
                        <label class="form-check-label" for="checkChecked">
                            Lettere minuscole
                        </label>
                    </div>
                </div>
    
                <div class="my-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name= "numbers" value="true" id="checkDefault">
                        <label class="form-check-label" for="checkDefault">
                            Numeri
                        </label>
                    </div>
                </div>
                
                <div class="my-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name= "special" value="true" id="checkChecked">
                        <label class="form-check-label" for="checkChecked">
                            Simboli
                        </label>
                    </div>
                </div>
    
                <button type="submit" class="btn btn-primary" value="submit">Genera pwd</button>
        </form>
        </div>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>