<?php
session_start(); 

class Passenger {
    private $name;
    private $age;
    private $seatNumber;

    public function __construct($name, $age, $seatNumber){
        $this->name = $name;
        $this->age = $age;
        $this->seatNumber = $seatNumber;
    }

    public function getName(){ return $this->name; }
    public function getAge(){ return $this->age; }
    public function getSeatNumber(){ return $this->seatNumber; }
}

if (!isset($_SESSION['reservations'])){
    $_SESSION['reservations'] = [];
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $age = $_POST["age"];
    $seatNumber = strtoupper(trim($_POST["seatNumber"]));

    if(!empty($name) && !empty($age) && !empty($seatNumber)) {
        if (isset($_SESSION['reservations'][$seatNumber])){
            $message = "Erro: O assento $seatNumber já está ocupado.";
        } else {
            $passenger = new Passenger($name, $age, $seatNumber);
            $_SESSION['reservations'][$seatNumber] = $passenger;
            $message = "Reserva realizada com sucesso para o assento $seatNumber.";
        }
    } else {
        $message = "Por favor, preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SISTEMA DE RESERVAS</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957'); background-size: cover; height: 100vh; padding: 20px; color: #333; }
        .container { background: rgba(255, 255, 255, 0.95); padding: 20px; border-radius: 10px; width: 800px; box-shadow: 0 0 10px rgba(0,0,0,0.3); margin: auto; }
        h2 { text-align: center; }
        form { margin-bottom: 20px; }
        input { padding: 8px; margin: 5px 0; width: 97%; border-radius: 5px; border: 1px solid #ccc; }
        button { padding: 10px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
        button:hover { background: #218838; }
        .message { margin: 10px 0; font-weight: bold; text-align: center; color: #d9534f; }
        .success { color: #28a745; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<div class="container">
    <h2>Reserva de Passagens</h2>
    
    <?php if($message): ?>
        <div class="message <?php echo (strpos($message, 'sucesso') !== false) ? 'success' : ''; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Nome do Passageiro" required>
        <input type="number" name="age" placeholder="Idade" required>
        <input type="text" name="seatNumber" placeholder="Número do Assento (Ex: 12A)" required>
        <button type="submit">Reservar Assento</button>
    </form>

    <hr>

    <h3>Lista de Reservas</h3>
    <table>
        <thead>
            <tr>
                <th>Assento</th>
                <th>Nome</th>
                <th>Idade</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($_SESSION['reservations'])): ?>
                <tr><td colspan="3">Nenhuma reserva feita ainda.</td></tr>
            <?php else: ?>
                <?php foreach($_SESSION['reservations'] as $res): ?>
                    <tr>
                        <td><strong><?php echo $res->getSeatNumber(); ?></strong></td>
                        <td><?php echo $res->getName(); ?></td>
                        <td><?php echo $res->getAge(); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>