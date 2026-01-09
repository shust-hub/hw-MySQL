<!DOCTYPE html>
<html lang="ru">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <!-- Bootstrap CSS -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
      <title>Оформление заказа</title>
   </head>
   <body>
      <div class="container">
         <?
            echo "<code><pre>";
            print_r($_REQUEST);
            echo "</pre></code>";
            
            if (isset($_REQUEST['submit'])){
                //подключаемся к БД
            	$DB_HOST='localhost:3306'; 
            	$DB_USER='cf411197_studash'; 
            	$DB_PASS='cmzfaN4C';
            	$DB_NAME='cf411197_studash';
                $link = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
                if (!$link) {
                     echo "Ошибка: Невозможно установить соединение с MySQL.";
                     echo "Код ошибки errno: ".mysqli_connect_errno( );
                     echo "Текст ошибки error: ".mysqli_connect_error( );
                } else {
            
                    // Защита данных
                    $name = mysqli_real_escape_string($link, $_REQUEST['user_name']);
                    $second_name = mysqli_real_escape_string($link, $_REQUEST['user_second_name']);
                    $last_name = mysqli_real_escape_string($link, $_REQUEST['user_last_name']);
            
                    $city = mysqli_real_escape_string($link, $_REQUEST['user_address_city']);
                    $street = mysqli_real_escape_string($link, $_REQUEST['user_address_street']);
                    $house = mysqli_real_escape_string($link, $_REQUEST['user_address_house']);
                    $flat = mysqli_real_escape_string($link, $_REQUEST['user_address_flat']);
            
                    $sql_contact = "INSERT INTO contacts (Name, SecondName, LastName) VALUES ('".$_REQUEST['user_name']."', '".$_REQUEST['user_second_name']."', '".$_REQUEST['user_last_name']."')";
                    $result = mysqli_query($link, $sql_contact);
                    $contact_id = mysqli_insert_id($link);
            
                    $sql_order = "INSERT INTO orders (ContactId, City, Street, House, Flat) VALUES ('".$contact_id."', '".$_REQUEST['user_address_city']."', '".$_REQUEST['user_address_street']."', '".$_REQUEST['user_address_house']."', '".$_REQUEST['user_address_flat']."')";
                    $result2 = mysqli_query($link, $sql_order);
                    $order_id = mysqli_insert_id($link);
            
                    // Получение полной информации о заказе и контакте
                    $sql_details = "
                        SELECT 
                            c.Name, c.SecondName, c.LastName, 
                            o.City, o.Street, o.House, o.Flat 
                        FROM contacts c
                        JOIN orders o ON c.id = o.ContactId
                        WHERE c.id = {$contact_id}";
            
                    $result_details = mysqli_query($link, $sql_details);
                    if ($result_details && mysqli_num_rows($result_details) > 0) {
                        $row = mysqli_fetch_assoc($result_details);
                        // Экранирование для безопасности вывода
                        $name = htmlspecialchars($row['Name']);
                        $secondName = htmlspecialchars($row['SecondName']);
                        $lastName = htmlspecialchars($row['LastName']);
                        $city = htmlspecialchars($row['City']);
                        $street = htmlspecialchars($row['Street']);
                        $house = htmlspecialchars($row['House']);
                        $flat = htmlspecialchars($row['Flat']);
            
                        echo "<h3>Спасибо за ваш заказ!</h3>";
                        echo "<p>Номер заказа: <strong>" . (int)$order_id . "</strong></p>";
                        echo "<h4>Информация о заказе:</h4>";
                        echo "<ul>";
                        echo "<li>Имя: $name</li>";
                        echo "<li>Фамилия: $lastName</li>";
                        echo "<li>Отчество: $secondName</li>";
                        echo "<li>Город: $city</li>";
                        echo "<li>Улица: $street</li>";
                        echo "<li>Дом: $house</li>";
                        echo "<li>Квартира: $flat</li>";
                        echo "</ul>";
                    } else {
                        echo "<p>Некорректная информация о заказе или контактных данных.</p>";
                    }
            
                }
            }
            ?>
         <h2>Оформление заказа</h2>
         <form method="POST">
            <fieldset>
               <legend>Контактная информация</legend>
               <div class="mb-3">
                  <label class="form-label">Ваше имя<span class="mf-req">*</span></label>
                  <input type="text" name="user_name" id="user_name" class="form-control" value=""><br>
                  <label class="form-label">Ваше отчество<span class="mf-req">*</span></label>
                  <input type="text" name="user_second_name" id="user_second_name" class="form-control" value=""><br>
                  <label class="form-label">Ваша фамилия<span class="mf-req">*</span></label>
                  <input type="text" name="user_last_name" id="user_last_name" class="form-control" value=""><br>
               </div>
            </fieldset>
            <fieldset>
               <legend>Адрес доставки</legend>
               <div class="mb-3">
                  <label class="form-label">Город<span class="mf-req">*</span></label>
                  <input type="text" name="user_address_city" id="user_address_city" class="form-control" value=""><br>
                  <label class="form-label">Улица<span class="mf-req">*</span></label>
                  <input type="text" name="user_address_street" id="user_address_street" class="form-control" value=""><br>
                  <label class="form-label">Дом и корпус<span class="mf-req">*</span></label>
                  <input type="text" name="user_address_house" id="user_address_house" class="form-control" value=""><br>
                  <label class="form-label">Квартира<span class="mf-req">*</span></label>
                  <input type="text" name="user_address_flat" id="user_address_flat" class="form-control" value=""><br>
               </div>
            </fieldset>
            <button type="submit" name="submit" class="btn btn-primary" value="submit">Заказать</button>
         </form>
         <div id="result"></div>
      </div>
   </body>
</html>