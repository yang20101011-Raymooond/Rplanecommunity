<!DOCYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rplane community</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url('/A6-EXG.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            font-family:Arial, Sans-Serif;
            position: relative;/*display of the background and pictures*/
        }
        .top-text {
            position: absolute;
            top:150px;
            width:100%;
            text-align: center;
            font-size: 32px;
            color: #000;/*display of the welcome text*/
        }
        .top-bar{
            background-color: rgb(59, 82, 201);
            height: 60px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 10;/*the top blue bar*/
        }
        #postbutton{
            position: absolute;
            top: 10px;
            left: 20px;
            padding: 10px 20px;
            background-color: #FFF;
            color: rgb(0,0,0);
            border: none;
            cursor: pointer;
            font-size: 16px;
            z-index: 20;/*display of the about button*/
        }
        #postbutton:hover {
            background-color: #E0E0E0 !important;
        }
        #aboutbutton{
            position: absolute;
            top: 10px;
            left: 100px;
            padding: 10px 20px;
            background-color: rgb(59, 82, 201);
            color: #FFF;
            border: none;
            cursor: pointer;
            font-size: 16px;
            z-index: 20;
        }
        #aboutbutton:hover{
            background-color: #1E3A8A !important;
        }
    </style>
</head>
<body>
    <?php
    $welcometext = "Welcome to rplane community";
    echo '<div class ="top-text">' . $welcometext . '</div>';
    ?>
    <div class = "top-bar"></div>
    <button id = "postbutton" onclick="window.location.href='http://39.108.185.227/post_page.php'">
    Post
    </button>
    <button id = "aboutbutton" onclick="window.location.href='http://39.108.185.227/about_page.php'">
    About
    </button> 
</body>
</html>
