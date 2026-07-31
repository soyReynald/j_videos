<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <link href="../main.css" rel="stylesheet" />
    <title>Jesus Christ alike videos</title>
</head>
<body style="background-color: #353535;">
    <div class="container" id="upload_section">
        <header style="position: relative;">
            <!-- LOGO may be here -->
            <span id="logo_container">
                <img src="../img/public/Jesus alike videos PROJECT - logo.jpg" alt="Logo" width="190"/>
            </span>
            <span id="avatar_container">
                <img src="../img/users/avatar_image.jpg" alt="Avatar" width="190"/>
            </span>

                <!-- <span>Username: <i>@soyReynald</i></span> -->

             <div style="right: 0; position: absolute; margin-right: 4%;">
                <canvas>
                    <!-- OPTIONS of the canvas are in the attributes -->
                </canvas>
             </div>

             <!-- Menu -->
                <!-- Navigation bar -->
                 <nav>
                    <button id="show_menu_icon" style="float: left;" onclick="javascript:hideNavBar()">↑</button>
                    <ul id="navbar_homepage" class="navbar_style">
                        <button onclick="javascript:hideNavBar()" style="float: left;">↑</button>
                        <li><a href="#">Home</a></li>
                        <li class="menu">
                            <a href="#">My videos</a>
                            <ul class="submenu">
                                <li><a href="#">Favorites</a></li>
                                <li><a href="#">Pinned videos</a></li>
                            </ul>
                        </li>
                        <li><a href="#">History</a></li>
                        <li><a href="#">Explore other channels (Community)</a></li>
                    </ul>
                </nav>
        </header>

        <div class="section" id="upload_division">
            
            <label class="block mb-2.5 text-sm font-medium text-heading" for="file_input">Upload file</label>
            <input class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body" id="file_input" type="file">

        </div>

    </div>
    <script src="../views/src/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>
</html>