<!DOCYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rplane post</title>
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
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1;
        }
        .top-bar{
            background-color: rgb(59, 82, 201);
            height: 60px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;/*the top blue bar*/
        }
        .post-modal{/*弹出窗口*/
            background: white;
            border-radius: 16px;
            padding: 30px;
            width: 600px;
            max-width: 90%;
            height: 500px;
            box-shadow: 0 0 30px rgba(0,0,0,0.5);
            z-index: 2;
            position: relative;
            overflow-y: auto;
           
            
        }
        #closebutton{
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 24px;
            border: none;
            border-radius: 50%;
            background-color: transparent;
            cursor: pointer;
            z-index: 20;
        }
        #closebutton:hover{
            background-color: #E0E0E0;
        }
        .post-title{
            font-size: 24px;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .post-input{
            width: 100%;
            height:300px;
            border: 2px solid #666;
            border-radius: 3px;
            padding: 10px;
            font-size: 16px;
            resize: none;
            margin-bottom: 20px;
            font-family: Arial;
        }
        .post-input::placeholder{
            color: #999;
            font-family: Arial;
        }
        .photo-upload{
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            cursor: pointer;
        }
        .photo-icon{
            width: 24px;
            height: 24px;
            margin-right: 10px;
            background-image: url('/icon-image.png');
            background-size: cover;
        }
        #photo-input{
            display: none;
        }
        .photo-text{
            font-size: 16px;
            color: #333;
        }
        .preview-container{
            display: flex;
            flex-wrap: wrap;
            width: 450px;
            gap: 10px;
        }
        .preview-img{ /*不需要在html定义，在javascript中定义*/
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
        #submitbutton{
            position: absolute;
            right: 30px;
            bottom: 50px;
            background-color: rgb(59, 82, 201);
            color: #FFF;
            font-size: 16px;
            border: none;
            border-radius: 20px;
            padding: 10px 20px;
            cursor: pointer;
        }
        #submitbutton:hover{
            background-color: #1E3A8A !important;
        }
    </style>
</head>
<body>
    <div class = "top-bar"></div>
    <div class = "post-modal">
        <button id="closebutton" onclick="window.location.href='http://www.rplanecommunity.com'">
            ×
        </button>
        <div class="post-title">Post something</div>
        <textarea class="post-input" placeholder="What to say..."></textarea><!输入框和引导输入文本>
        <label class="photo-upload" for="photo-input"><!上传图片>
            <div class="photo-icon"></div>
            <div class="photo-text">Add photo</div>
            <input type="file" id="photo-input" accept="image/*" multiple><!确定上传类型>
        </label>
        <div class="preview-container"></div>
        <button id="submitbutton">Submit</button>
    </div>
</body>
<script>
    document.addEventListener("DOMContentLoaded", function() { //等待页面加载
        const photoInput = document.getElementById("photo-input"); //从html获取photo-input, “获取图片”
        const previewContainer = document.querySelector(".preview-container"); //获取preview-container
        
        photoInput.addEventListener("change", function(event) { //当用户选择文件
            const files = Array.from(event.target.files); //将文件转化为数组
            //previewContainer.innerHTML = "";
            const limitedFiles = files.slice(0, 9); 
            
        limitedFiles.forEach(file => {
            // 检查是否为图片类型
            if (!file.type.startsWith("image/")) {
                alert(`${file.name} is not a picture file`);
                return;
            }    
            const reader = new FileReader();
            reader.readAsDataURL(file)

            reader.onload = function(e) { //文件读取完成后
                const img = document.createElement("img");// 创建一个 <img> 元素用于预览
                img.src = e.target.result;           // 把图片内容赋值给 img.src
                img.classList.add("preview-img");    // 应用我们之前定义的样式

                img.addEventListener("click", () => {
                    img.remove();                    // 点击后从页面移除
                });
                previewContainer.appendChild(img);
            };
        });
    });
});
</script>
</html>




