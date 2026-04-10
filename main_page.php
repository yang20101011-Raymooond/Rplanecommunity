<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rplane community</title>
    <style>
        body{
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            margin: 0;
            padding: 30px;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e7eb 50%, #dbe2e9 100%);
            font-family: "Calibri", Sans-Serif;
            background-image: url('/DSC_1209.JPG');
            background-size: cover;
            
        }
        .top-bar{
            background-color: rgb(59, 82, 201);
            height: 60px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 10;
        }
        #postbutton{
            position: absolute;
            top: 10px;
            left: 20px;
            padding: 10px 20px;
            background-color: #FFF;
            color: #000;
            border: none;
            cursor: pointer;
            font-size: 16px;
            z-index: 20;
        }
        #postbutton:hover{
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
        .top_rplane{
            position: absolute;
            top: 15px;
            right: 30px;
            padding: 0;
            background-color: rgb(59, 82, 201);
            color: #FFF;
            font-family: "copperplate", fantasy;
            font-weight: bold;
            font-size: 32px;
            cursor: pointer;
            z-index: 20;
        }
        .wide_container{
            
            border: 1px solid rgba(255,255,255,0.25);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            backdrop-filter: blur(20px); /* 毛玻璃 */
            -webkit-backdrop-filter: blur(20px);
            
            max-width: 1200px;
            margin: 80px auto 30px;
            padding: 15px;
            z-index: 20;
            background: rgba(255,255,255,0.7);
        }
        p{
            font-size: 22px;
            font-weight: bold;
            color: rgb(11, 26, 59);
            
        }
        .image_row{
            display: flex;
            margin-bottom: 50px;
            
        }
        .passenger_aircraft{
            position: relative;
            border: none;
            width: 320px;
            height: 210px;
            gap: 0;
            border-radius: 0 0 0 10px;
            box-sizing: border-box;
            padding: 20px 10px;
            cursor: pointer;
            
        }
        .passenger_aircraft .image-layer1{
            position: absolute;
            inset: 0;
            background-image: url('/aircraft_1.jpg');
            background-size: cover;
            border-radius: 0 0 0 10px;
        }
        .passenger_aircraft .image-layer1::before{
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.4);
            border-radius: 0 0 0 10px;
            z-index: 1;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .passenger_aircraft:hover .image-layer1::before{
            background: rgba(0,0,0,0);
        }
        .plane_spot{
            position: relative;
            border: none;
            width: 300px;
            height: 210px;
            padding: 20px 10px;
            box-sizing: border-box;
            cursor: pointer;
        }
        .plane_spot .image-layer2{
            position: absolute;
            inset: 0;
            background-image: url('/plane_spot.webp');
            background-size: cover;
            
        }
        .plane_spot .image-layer2::before{
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 1;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .plane_spot:hover .image-layer2::before{
            background: rgba(0,0,0,0);
        }
        .links_aviation{
            position: relative;
            border: none;
            width: 300px;
            height: 210px;
            padding: 20px 10px;
            box-sizing: border-box;
            cursor: pointer;
        }
        .links_aviation .image-layer3{
            position: absolute;
            inset: 0;
            background-image: url('/links_aviation.jpg');
            background-size: cover;
        }
        .links_aviation .image-layer3::before{
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 1;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .links_aviation:hover .image-layer3::before{
            background: rgba(0,0,0,0);
        }
        .sustainability_aviation{
            position: relative;
            border: none;
            width: 300px;
            height: 210px;
            cursor: pointer;
            padding: 20px 10px;
            box-sizing: border-box;
            border-radius: 0 0 10px 0;
        }
        .sustainability_aviation .image-layer4{
            position: absolute;
            inset: 0;
            background-image: url('/sustainability_aviation.jpeg');
            background-size: cover;
        }
        .sustainability_aviation .image-layer4::before{
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.4);
            border-radius: 0 0 10px 0;
            z-index: 1;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .sustainability_aviation:hover .image-layer4::before{
            background: rgba(0,0,0,0);
        }
        h{
            position: relative;
            font-size: 18px;
            font-family: 'Calibri', Sans-Serif;
            color: #FFF; 
            z-index: 10;
        }
    </style>
</head>
<body>
    <div class="top-bar"></div>
    <button id="postbutton" onclick="window.location.href='http://www.rplanecommunity.com/post_page_main.php'">
    Post
    </button>
    <button id="aboutbutton" onclick="window.location.href='http://www.rplanecommunity.com/about_page.html'">
    About
    </button>
    <div class="top_rplane" onclick="window.location.href='http://www.rplanecommunity.com'">RPLANE</div>
    <div class="wide_container">
        <p>Aviation Information Dashboard</p>
        <div class="image_row">   
            <div class="passenger_aircraft" onclick="window.location.href='http://www.rplanecommunity.com/aircraftinfo.html'">
                <div class="image-layer1"></div>
                <h>Aircraft Information</h>
            </div>
            <div class="plane_spot" onclick="window.location.href='http://www.rplanecommunity.com/spottinglocation.html'">
                <div class="image-layer2"></div>
                <h>Planespot location</h>
            </div>
            <div class="links_aviation" onclick="window.location.href='http://www.rplanecommunity.com/links.html'">
                <div class="image-layer3"></div>
                <h>Aviation website links</h>
            </div>
            <div class="sustainability_aviation" onclick="window.location.href='http://www.rplanecommunity.com/aviation_and_sustainability.html'">
                <div class="image-layer4"></div>
                <h>Sustainability</h>
            </div>
        </div>
        <p>Planespotters Discussion</p>
    </div>
</body>
</html>