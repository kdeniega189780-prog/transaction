
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Transaction System</title>
    

    <style>
        body {
        
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-image: url('green1.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
 }

 

/* Smooth animation for the container background */
@keyframes containerShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}


form {
    background: transparent;
    backdrop-filter: blur(0px); /* blurs background behind form */
    padding: 20px;
    border-radius: 8px;

}
   .container {
    background: transparent;
    backdrop-filter: blur(0px); /* adds blur to background behind container */
    padding: 30px;
    border-radius: 8px;
    border: 3px solid green;
    box-shadow: 0 8px 10px rgba(26, 73, 44, 0.1);
    width: 400px;
    
    /* Gradient background inside the form */
    background: transparent;
  background-size: 400% 400%;
  animation: containerShift 12s ease infinite;
}


        section{
            background: rgba(255, 255, 255, 0.1); /* very light transparent overlay */
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100vh;
           

        }
         .cart-emoji {
           font-size: 48px;        /* Make it bigger */
           display: inline-block;
           margin-right: 10px;
           filter: drop-shadow(2px 4px 6px rgba(0,100,0,0.5)); /* Optional shadow */
}

        h2 {
           font-family: 'Poppins', sans-serif;
           font-size: 30px;
           font-weight: 600;
           text-align: center;
           color: #1e4d2b;
           margin-bottom: 20px;
        }
        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
            color: hsl(129, 59%, 7%);
            
            
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
            border: 3px solid green;

        }

        button {
            width: 100%;
            padding: 12px;
            background:rgb(25, 204, 34) ;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover {
            background: rgb(25, 204, 34);
        }
        .note {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<section>
    <div class="container">
        <h2><span class="cart-emoji">🛒</span> TRANSACTION SYSTEM</h2>
        <p style="text-align: center; color: #666;"> What would you like to buy today?</p>
        
        <form method="POST" action="process.php">
            <label for="item">Item Name:</label>
            <input type="text" id="item" name="item" required placeholder=" Item">
            
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required placeholder="00.00">
            
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" min="1" required placeholder="1">
            
            <button type="submit">Process Transaction</button>
        </form>
        
        <div class="note">
           🛍️ Enjoy your shopping! Click submit to see the transaction summary.
        </div>
    </div>
</section>
</body>
</html>