<?php
/**
 * File: 404.php
 * Purpose: Display when a page or post is not found
 * Theme: BizFlex
 * Author: Naveed Anjum
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Outfit:400" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Chango" rel="stylesheet">
    <meta name="robots" content="noindex, follow">
    <?php wp_head(); ?>
    <style>
        * {
          -webkit-box-sizing: border-box;
          box-sizing: border-box;
      }

      body {
          padding: 0;
          margin: 0;
      }

      #notfound {
          position: relative;
          height: 95vh;
          text-align: center;
      }

      #notfound .notfound {
          position: absolute;
          left: 50%;
          top: 50%;
          -webkit-transform: translate(-50%, -50%);
          -ms-transform: translate(-50%, -50%);
          transform: translate(-50%, -50%);
      }

      .notfound {
          max-width: 520px;
          width: 100%;
          line-height: 1.4;
      }

      .notfound .notfound-404 h1 {
          font-family: 'Chango', cursive;
          font-size: 80px;
          color: #015f85;
          font-weight: 400;
          text-transform: uppercase;
          margin: 0px;
          line-height: 1.1;
          margin-bottom: 10px;
      }

      .notfound h2 {
          font-family: 'Outfit', cursive;
          font-size: 50px;
          color: #015f85;
          font-weight: 400;
          margin: 0px;
          line-height: 1.1;
          margin-bottom: 10px;
      }

      .notfound p {
          font-family: 'Outfit', sans-serif;
          font-size: 20px;
          font-weight: 400;
          color: #404040;
          margin-top: 5px;
      }

      .notfound a {
        font-family: 'Outfit', sans-serif;
        color: #ffffff;
        font-weight: 400;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 5px;
        display: inline-block;
        background-color: #1b8744;
    }

    @media only screen and (max-width: 480px) {
      .notfound {
        padding-left: 15px;
        padding-right: 15px;
    }
    .notfound>div:first-child {
        padding: 0px;
        height: auto;
    }
    .notfound .notfound-404 {
        position: relative;
        margin-bottom: 15px;
    }
    .notfound h2 {
        font-size: 42px;
    }
}
</style>
</head>

<body>

    <div id="notfound">
        <div class="notfound">
            <div>
                <div class="notfound-404">
                    <h1>404</h1>
                </div>
                <h2>Page Not Found</h2>
            </div>
            <p>The page you are looking for might have been removed had its name changed or is temporarily unavailable.</p>
            <p><a href="<?php echo get_bizflex_home_url(); ?>">Back to Homepage</a></p>
        </div>
    </div>
</body>
</html>

