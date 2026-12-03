<script type="text/javascript" src="https://arwanacitra.com/wp-includes/js/jquery/jquery.min.js?ver=3.6.4"></script>
	<script type="text/javascript" src="https://cdn.tailwindcss.com"></script>
	<!-- <link rel="stylesheet" type="text/css" href="https://cdn.tailwindcss.com"> -->
	<style type="text/css">
		.red h3 {
            color: red;
        }

        .blue h3 {
            color: blue;
        }

        .green h3 {
            color: green;
        }
	</style>
<form id="filters" class="max-w-6xl mx-auto flex justify-center p-4">
  <div class="grid sm:grid-cols-4 sm:grid-rows-1 grid-rows-3 gap-4 w-full sm:w-auto">
    <!-- <select name="type" id="type" class="border p-2 focus:outline-none">
      <option value="" selected>Choose Type</option>
      <option value="red">Red</option>
      <option value="blue">Blue</option>
      <option value="green">Green</option>
    </select> -->
    <select data-filter="ukuran" class="filter-ukuran border p-2 focus:outline-none">
        <option value="">Size</option>
        <option value="">Show All</option>
    </select>    
    <select data-filter="Tipe" class="filter-tipe border p-2 focus:outline-none">
        <option value="">Color</option>
        <option value="">Show All</option>
    </select>    
    <select data-filter="warna" class="filter-warna border p-2 focus:outline-none">
        <option value="">Tipe</option>
        <option value="">Show All</option>
    </select>    
    <div class="flex sm:grid-cols-2 sm:grid-rows-1 grid-rows-1 gap-2 w-full sm:w-auto">
        <input type="text" name="keyword" class="border w-full p-2 focus:outline-none" placeholder="Search by keyword...">
        <button class="w-10 p-2.5 ml-2 text-sm font-medium text-white bg-blue-700 rounded-lg border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
        </button>
    </div>
  </div>
</form>
<div class="wrapper max-w-3xl mx-auto px-4" style="padding-top:2rem;padding-bottom:2rem;">
  <div class="item red my-2 p-4 border">
    <h3 class="font-semibold">What is Lorem Ipsum?</h3>
    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
      industry's standard dummy text ever since the 1500s.</p>
  </div>
  <div class="item blue my-2 p-4 border">
    <h3 class="font-semibold">Why do we use it?</h3>
    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
      industry's standard dummy text ever since the 1500s.</p>
  </div>
  <div class="item green my-2 p-4 border">
    <h3 class="font-semibold">Nam porta tempus elit</h3>
    <p>imperdiet dolor, sed convallis lacus sollicitudin at. Integer tempor elementum dolor a fermentum. Sed
      erat
      lorem, tempus mollis mi tincidunt, laoreet faucibus ex.</p>
  </div>
  <div class="item red my-2 p-4 border">
    <h3 class="font-semibold">Pellentesque a tincidunt metus</h3>
    <p>Magna adipisicing labore aute dolore. Officia tempor reprehenderit ad id sunt nisi pariatur. Minim
      ullamco
      aliqua et velit esse veniam.</p>
  </div>
  <div class="item blue my-2 p-4 border">
    <h3 class="font-semibold">Tempor irure laboris veniam</h3>
    <p>Ut ad eiusmod adipisicing enim culpa mollit. Do ad adipisicing dolor incididunt dolor ad amet cupidatat.
      Nisi
      minim veniam cillum eu fugiat exercitation ut quis. Mollit velit adipisicing elit qui. Eu in esse elit
      culpa.</p>
  </div>
  <div class="item blue my-2 p-4 border">
    <h3 class="font-semibold">Nostrud id commodo excepteur est</h3>
    <p>Dolore incididunt tempor consectetur deserunt proident id minim exercitation consectetur. Ipsum enim eu
      sit
      duis adipisicing id incididunt. Dolore eu eu sunt nostrud occaecat elit ipsum enim aliquip.</p>
  </div>
  <div class="item green my-2 p-4 border">
    <h3 class="font-semibold">Anim ipsum voluptate ex ex</h3>
    <p>Incididunt qui magna et laborum voluptate amet enim. Ex veniam ipsum sit excepteur. Amet commodo commodo
      labore ipsum ut incididunt. Ipsum et ad adipisicing dolore sit pariatur laboris.</p>
  </div>
  <div class="item red my-2 p-4 border">
    <h3 class="font-semibold">Exercitation id reprehenderit occaecat</h3>
    <p>Consequat minim in duis enim in aliqua elit et. Reprehenderit officia proident est minim fugiat nisi
      laboris
      esse ad. Qui culpa elit deserunt aliquip reprehenderit reprehenderit occaecat. Incididunt nulla irure
      magna
      eiusmod dolor. Cupidatat pariatur cupidatat consequat quis.</p>
  </div>
</div>
<hr/>
<section id="products" class="px-10 w-fit mx-auto grid grid-cols-1 lg:grid-cols-4 md:grid-cols-3 sm-grid-cols-2 justify-items-center justify-center gap-y-20 gap-x-7 mt-10 mb-5 divide-x divide-y">
</section>
<div class="pagination flex justify-center my-5"></div>
<script type="text/javascript">

  var data = [
        {
            "id_katalog": "146",
            "kode": "1812 BN",
            "real_kode": "1812",
            "warna": "BROWN",
            "gambar": "AD_1812_BN_(FILEminimizer).jpg",
            "mockup": "nn.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "147",
            "kode": "1812 GY",
            "real_kode": "1812",
            "warna": "GREY",
            "gambar": "AD_1812_GY_(FILEminimizer).jpg",
            "mockup": "tie_logo.gif",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "166",
            "kode": "1869 BG",
            "real_kode": "1869",
            "warna": "BEIGE",
            "gambar": "AD_1869_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "167",
            "kode": "1869 BN",
            "real_kode": "1869",
            "warna": "BROWN",
            "gambar": "AD_1869_BN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "177",
            "kode": "ANKARA BL",
            "real_kode": "ANKARA",
            "warna": "BLUE",
            "gambar": "ANKARA_BL_(FILEminimizer).jpg",
            "mockup": "2XBF4W_mock_interior_Unnamed_Space-456.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "178",
            "kode": "ANKARA BN",
            "real_kode": "ANKARA",
            "warna": "BROWN",
            "gambar": "ANKARA_BN_(FILEminimizer).jpg",
            "mockup": "URMH3Y_mock_interior_Unnamed_Space-455.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "179",
            "kode": "ANKARA GY",
            "real_kode": "ANKARA",
            "warna": "GREY",
            "gambar": "ANKARA_GY_(FILEminimizer).jpg",
            "mockup": "T6WPVC_mock_interior_Unnamed_Space-458.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "182",
            "kode": "BORNEO BN",
            "real_kode": "BORNEO",
            "warna": "BROWN",
            "gambar": "BORNEO_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "184",
            "kode": "GARDENIA BG",
            "real_kode": "GARDENIA",
            "warna": "BEIGE",
            "gambar": "GARDENIA_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "185",
            "kode": "GARDENIA BL",
            "real_kode": "GARDENIA",
            "warna": "BLUE",
            "gambar": "GARDENIA_BL_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "187",
            "kode": "GARDENIA GY",
            "real_kode": "GARDENIA",
            "warna": "GREY",
            "gambar": "GARDENIA_GY_(FILEminimizer).JPG",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "188",
            "kode": "MADRID BG",
            "real_kode": "MADRID",
            "warna": "BEIGE",
            "gambar": "Madrid_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "189",
            "kode": "MAGNOLIA BG",
            "real_kode": "MAGNOLIA",
            "warna": "BEIGE",
            "gambar": "MAGNOLIA_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "190",
            "kode": "MAGNOLIA GY",
            "real_kode": "MAGNOLIA",
            "warna": "GREY",
            "gambar": "MAGNOLIA_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "194",
            "kode": "SAHARA BN",
            "real_kode": "SAHARA",
            "warna": "BROWN",
            "gambar": "SAHARA_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "225",
            "kode": "4988 DGN",
            "real_kode": "4988",
            "warna": "DARK GREEN",
            "gambar": "AR_4988_DGN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "226",
            "kode": "7711 BG",
            "real_kode": "7711",
            "warna": "BEIGE",
            "gambar": "AR_7711_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "227",
            "kode": "7711 BL",
            "real_kode": "7711",
            "warna": "BLUE",
            "gambar": "AR_7711_BL_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "228",
            "kode": "7711 CM",
            "real_kode": "7711",
            "warna": "CREAM",
            "gambar": "AR_7711_CM_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "229",
            "kode": "7711 GN",
            "real_kode": "7711",
            "warna": "GREEN",
            "gambar": "AR_7711_GN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "230",
            "kode": "7711 GY",
            "real_kode": "7711",
            "warna": "GREY",
            "gambar": "AR_7711_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "231",
            "kode": "7722 BG",
            "real_kode": "7722",
            "warna": "BEIGE",
            "gambar": "AR_7722_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "232",
            "kode": "7722 CM",
            "real_kode": "7722",
            "warna": "CREAM",
            "gambar": "AR_7722_CM_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "233",
            "kode": "7722 GN",
            "real_kode": "7722",
            "warna": "GREEN",
            "gambar": "AR_7722_GN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "234",
            "kode": "7722 GY",
            "real_kode": "7722",
            "warna": "GREY",
            "gambar": "AR_7722_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "235",
            "kode": "7733 BG",
            "real_kode": "7733",
            "warna": "BEIGE",
            "gambar": "AR_7733_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "236",
            "kode": "7733 CM",
            "real_kode": "7733",
            "warna": "CREAM",
            "gambar": "AR_7733_CM_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "237",
            "kode": "7733 GN",
            "real_kode": "7733",
            "warna": "GREEN",
            "gambar": "AR_7733_GN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "238",
            "kode": "7733 GY",
            "real_kode": "7733",
            "warna": "GREY",
            "gambar": "AR_7733_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "239",
            "kode": "7755 BG",
            "real_kode": "7755",
            "warna": "BEIGE",
            "gambar": "AR_7755_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "240",
            "kode": "7755 BL",
            "real_kode": "7755",
            "warna": "BLUE",
            "gambar": "AR_7755_BL_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "241",
            "kode": "7755 CM",
            "real_kode": "7755",
            "warna": "CREAM",
            "gambar": "AR_7755_CM_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "242",
            "kode": "7755 GN",
            "real_kode": "7755",
            "warna": "GREEN",
            "gambar": "AR_7755_GN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "243",
            "kode": "7755 GY",
            "real_kode": "7755",
            "warna": "GREY",
            "gambar": "AR_7755_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "244",
            "kode": "7755 PK",
            "real_kode": "7755",
            "warna": "PINK",
            "gambar": "AR_7755_PK_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "245",
            "kode": "8822 BG",
            "real_kode": "8822",
            "warna": "BEIGE",
            "gambar": "AR_8822_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "246",
            "kode": "8822 BL",
            "real_kode": "8822",
            "warna": "BLUE",
            "gambar": "AR_8822_BL_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "247",
            "kode": "8822 CM",
            "real_kode": "8822",
            "warna": "CREAM",
            "gambar": "AR_8822_CM_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "248",
            "kode": "8822 GN",
            "real_kode": "8822",
            "warna": "GREEN",
            "gambar": "AR_8822_GN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "249",
            "kode": "8822 GY",
            "real_kode": "8822",
            "warna": "GREY",
            "gambar": "AR_8822_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "255",
            "kode": "9999 BG",
            "real_kode": "9999",
            "warna": "BEIGE",
            "gambar": "AR_9999_BG_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "256",
            "kode": "9999 BL",
            "real_kode": "9999",
            "warna": "BLUE",
            "gambar": "AR_9999_BL_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "257",
            "kode": "9999 CM",
            "real_kode": "9999",
            "warna": "CREAM",
            "gambar": "AR_9999_CM_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "258",
            "kode": "9999 GN",
            "real_kode": "9999",
            "warna": "GREEN",
            "gambar": "AR_9999_GN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "259",
            "kode": "9999 GY",
            "real_kode": "9999",
            "warna": "GREY",
            "gambar": "AR_9999_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "260",
            "kode": "9999 PK",
            "real_kode": "9999",
            "warna": "PINK",
            "gambar": "AR_9999_PK_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "261",
            "kode": "4660 WP",
            "real_kode": "4660",
            "warna": "WHITE PLAIN",
            "gambar": "AR_4660_WP_(FILEminimizer).png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "11",
            "tipe": "Plain"
        },
        {
            "id_katalog": "263",
            "kode": "4693 BK",
            "real_kode": "4693",
            "warna": "BLACK",
            "gambar": "AR_4693_BK_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "11",
            "tipe": "Plain"
        },
        {
            "id_katalog": "528",
            "kode": "1815 BN",
            "real_kode": "1815",
            "warna": "BROWN",
            "gambar": "AD_1815_BN_40X40.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "529",
            "kode": "1815 GY",
            "real_kode": "1815",
            "warna": "GREY",
            "gambar": "AD_1815_GY_40X40.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "545",
            "kode": "RAFFLESIA CM",
            "real_kode": "RAFFLESIA",
            "warna": "CREAM",
            "gambar": "RAFLESIA_CM.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "546",
            "kode": "RAFFLESIA GY",
            "real_kode": "RAFFLESIA",
            "warna": "GREY",
            "gambar": "RAFLESIA_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "570",
            "kode": "KAIRO BL",
            "real_kode": "KAIRO",
            "warna": "BLUE",
            "gambar": "Kairo_BL.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "577",
            "kode": "KAIRO BN",
            "real_kode": "KAIRO",
            "warna": "BROWN",
            "gambar": "Kairo_BN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "588",
            "kode": "1813 BN",
            "real_kode": "1813",
            "warna": "BROWN",
            "gambar": "AD_1813_BN.jpg",
            "mockup": "KHANSA.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "589",
            "kode": "1813 GY",
            "real_kode": "1813",
            "warna": "GREY",
            "gambar": "AD_1813_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "615",
            "kode": "4988 DBN",
            "real_kode": "4988",
            "warna": "DARK BROWN",
            "gambar": "AR_4988_DBN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "616",
            "kode": "4988 DGY",
            "real_kode": "4988",
            "warna": "DARK GREY",
            "gambar": "AR_4988_DGY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "632",
            "kode": "MAPLE GN",
            "real_kode": "MAPLE",
            "warna": "GREEN",
            "gambar": "Mapple_GN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "634",
            "kode": "MAPLE GY",
            "real_kode": "MAPLE",
            "warna": "GREY",
            "gambar": "Mapple_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "635",
            "kode": "MAPLE CM",
            "real_kode": "MAPLE",
            "warna": "CREAM",
            "gambar": "Mapple_CM.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "661",
            "kode": "TIARA GY",
            "real_kode": "TIARA",
            "warna": "GREY",
            "gambar": "TIARA_GY_LowRes.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "662",
            "kode": "MIRAGE CM",
            "real_kode": "MIRAGE",
            "warna": "CREAM",
            "gambar": "MIRAGE_CM_LowRes.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "667",
            "kode": "MALLORCA BN",
            "real_kode": "MALLORCA",
            "warna": "BROWN",
            "gambar": "Mallorca_BN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "708",
            "kode": "BOSTON CM",
            "real_kode": "BOSTON",
            "warna": "CREAM",
            "gambar": "Boston_CM.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "709",
            "kode": "BOSTON GY",
            "real_kode": "BOSTON",
            "warna": "GREY",
            "gambar": "Boston_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "710",
            "kode": "1816 BN",
            "real_kode": "1816",
            "warna": "brown",
            "gambar": "AD_1816_BN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "711",
            "kode": "1816 GY",
            "real_kode": "1816",
            "warna": "grey",
            "gambar": "AD_1816_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "720",
            "kode": "CARARA",
            "real_kode": "CARARA",
            "warna": "White",
            "gambar": "Carara_wt.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "742",
            "kode": "PINEWOOD BG",
            "real_kode": "MAHONY",
            "warna": "BEIGE",
            "gambar": "Mahoni_BG.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "743",
            "kode": "EBONY BG",
            "real_kode": "EBONY",
            "warna": "BEIGE",
            "gambar": "Ebony_BG.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "744",
            "kode": "TAHITI BN",
            "real_kode": "TAHITI",
            "warna": "BROWN",
            "gambar": "Tahiti_BN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "5",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "745",
            "kode": "TAHITI BL",
            "real_kode": "TAHITI",
            "warna": "BLUE",
            "gambar": "Tahiti_BL.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "746",
            "kode": "TAHITI GY",
            "real_kode": "TAHITI",
            "warna": "GREY",
            "gambar": "Tahiti_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "764",
            "kode": "7799 BG",
            "real_kode": "7799",
            "warna": "BEIGE",
            "gambar": "AR_7799_BG.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "765",
            "kode": "7799 BL",
            "real_kode": "7799",
            "warna": "BLUE",
            "gambar": "AR_7799_BL.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "766",
            "kode": "7799 CM",
            "real_kode": "7799",
            "warna": "CREAM",
            "gambar": "AR_7799_CM.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "767",
            "kode": "7799 GN",
            "real_kode": "7799",
            "warna": "GREEN",
            "gambar": "AR_7799_GN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "768",
            "kode": "7799 GY",
            "real_kode": "7799",
            "warna": "GREY",
            "gambar": "AR_7799_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "769",
            "kode": "7799 PK",
            "real_kode": "7799",
            "warna": "PINK",
            "gambar": "AR_7799_PK.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "770",
            "kode": "7788 BG",
            "real_kode": "7788",
            "warna": "BEIGE",
            "gambar": "AR_7788_BG.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "771",
            "kode": "7788 BL",
            "real_kode": "7788",
            "warna": "BLUE",
            "gambar": "AR_7788_BL.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "772",
            "kode": "7788 CM",
            "real_kode": "7788",
            "warna": "CREAM",
            "gambar": "AR_7788_CM.JPG",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "773",
            "kode": "7788 GN",
            "real_kode": "7788",
            "warna": "GREEN",
            "gambar": "AR_7788_GN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "774",
            "kode": "7788 GY",
            "real_kode": "7788",
            "warna": "GREY",
            "gambar": "AR_7788_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "776",
            "kode": "7788 PK",
            "real_kode": "7788",
            "warna": "PINK",
            "gambar": "AR_7788_PK.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "857",
            "kode": "SAHARA BL",
            "real_kode": "SAHARA",
            "warna": "BLUE",
            "gambar": "_Sahara_BL.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "858",
            "kode": "SAHARA GY",
            "real_kode": "SAHARA",
            "warna": "GREY",
            "gambar": "_Sahara_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "880",
            "kode": "MARS BG",
            "real_kode": "MARS",
            "warna": "BEIGE",
            "gambar": "_Mars_BN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "881",
            "kode": "MARS GY",
            "real_kode": "MARS",
            "warna": "GREY",
            "gambar": "_Mars_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "894",
            "kode": "LAZIO BN",
            "real_kode": "LAZIO",
            "warna": "BROWN",
            "gambar": "_Lazio_BN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "904",
            "kode": "TAHITI GN",
            "real_kode": "TAHITI",
            "warna": "GREEN",
            "gambar": "_Tahiti_GN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "962",
            "kode": "MALTA BL",
            "real_kode": "MALTA",
            "warna": "BLUE",
            "gambar": "_Malta_BL.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "963",
            "kode": "MALTA BN",
            "real_kode": "MALTA",
            "warna": "BROWN",
            "gambar": "_Malta_BN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "964",
            "kode": "MALTA GN",
            "real_kode": "MALTA",
            "warna": "GREEN",
            "gambar": "_Malta_GN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "965",
            "kode": "MALTA GY",
            "real_kode": "MALTA",
            "warna": "GREY",
            "gambar": "_Malta_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "972",
            "kode": "SAHARA GN",
            "real_kode": "SAHARA",
            "warna": "GREEN",
            "gambar": "_Sahara_GN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "977",
            "kode": "WOODBURY BG",
            "real_kode": "WOODBURY",
            "warna": "BEIGE",
            "gambar": "_Woodbury_BG.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "981",
            "kode": "GARDENIA GN",
            "real_kode": "GARDENIA",
            "warna": "GREEN",
            "gambar": "_Gardenia_GN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "982",
            "kode": "MAGNOLIA GN",
            "real_kode": "MAGNOLIA",
            "warna": "GREEN",
            "gambar": "_Magnolia_GN.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "984",
            "kode": "ANKARA GN",
            "real_kode": "ANKARA",
            "warna": "GREEN",
            "gambar": "_Ankara_GN.jpg",
            "mockup": "FXXMB8_mock_interior_Unnamed_Space-457.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1003",
            "kode": "MIRAGE GN",
            "real_kode": "MIRAGE",
            "warna": "GREEN",
            "gambar": "_Mirage_GN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1004",
            "kode": "ARKANSAS BN",
            "real_kode": "ARKANSAS",
            "warna": "BROWN",
            "gambar": "_Arkansas_BN.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1005",
            "kode": "ARKANSAS GY",
            "real_kode": "ARKANSAS",
            "warna": "GREY",
            "gambar": "_Arkansas_GY.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1054",
            "kode": "BOSTON BG",
            "real_kode": "BOSTON",
            "warna": "BEIGE",
            "gambar": "Boston_BG_bb.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1055",
            "kode": "BOSTON BL",
            "real_kode": "BOSTON",
            "warna": "BLUE",
            "gambar": "Boston_BL_bb.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1129",
            "kode": "AZALEA CM",
            "real_kode": "AZALEA",
            "warna": "CREAM",
            "gambar": "AZALEA_CM_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1130",
            "kode": "AZALEA GY",
            "real_kode": "AZALEA",
            "warna": "GREY",
            "gambar": "AZALEA_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1131",
            "kode": "ASTANA BN",
            "real_kode": "ASTANA",
            "warna": "BROWN",
            "gambar": "Astana_BN_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1190",
            "kode": "ZARAGOZA BG",
            "real_kode": "ZARAGOZA",
            "warna": "BEIGE",
            "gambar": "Zaragoza_BG_(FILEminimizer).jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1191",
            "kode": "ZARAGOZA GY",
            "real_kode": "ZARAGOZA",
            "warna": "GREY",
            "gambar": "Zaragoza_GY_(FILEminimizer).jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1194",
            "kode": "POTENZA BG",
            "real_kode": "POTENZA",
            "warna": "BEIGE",
            "gambar": "POTENZA_BG.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1195",
            "kode": "POTENZA GY",
            "real_kode": "POTENZA",
            "warna": "GREY",
            "gambar": "POTENZA_GY.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1213",
            "kode": "OSLO BG",
            "real_kode": "OSLO",
            "warna": "BEIGE",
            "gambar": "8JK8W0_OSLO_BG_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1214",
            "kode": "MANILA BG",
            "real_kode": "MANILA",
            "warna": "BEIGE",
            "gambar": "NEC3G5_Manila_BG_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1217",
            "kode": "DUBLIN BG",
            "real_kode": "DUBLIN",
            "warna": "BEIGE",
            "gambar": "FVZ7TQ_DUBLIN_BEIGE_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1218",
            "kode": "DUBLIN BL",
            "real_kode": "DUBLIN",
            "warna": "BLUE",
            "gambar": "CNIEY8_DUBLIN_BLUE_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1219",
            "kode": "DUBLIN GN",
            "real_kode": "DUBLIN",
            "warna": "GREEN",
            "gambar": "ZK597G_DUBLIN_GREEN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1220",
            "kode": "POTENZA CM",
            "real_kode": "POTENZA",
            "warna": "CREAM",
            "gambar": "U9FOCH_Potenza_CM.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1221",
            "kode": "POTENZA BL",
            "real_kode": "POTENZA",
            "warna": "BLUE",
            "gambar": "YBZBIP_Potenza_BL.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1233",
            "kode": "LISBON BG",
            "real_kode": "LISBON",
            "warna": "BEIGE",
            "gambar": "EBSWN7_Lisbon_BG_jpeg_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1263",
            "kode": "MIRAGE BN",
            "real_kode": "MIRAGE",
            "warna": "BROWN",
            "gambar": "YV3ZSR_Mirage_brown_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1264",
            "kode": "LEICESTER BG",
            "real_kode": "LEICESTER",
            "warna": "BEIGE",
            "gambar": "2EYZ1G_Leicester_Bg_(FILEminimizer).jpg.jpg",
            "mockup": "D5327W_mock_interior_Unnamed_Space-844.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1265",
            "kode": "ALMARIA BN",
            "real_kode": "ALMARIA",
            "warna": "BROWN",
            "gambar": "92S6P7_Almaria_(FILEminimizer).jpg.jpg",
            "mockup": "58T7RZ_mock_interior_Unnamed_Space-808.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1266",
            "kode": "DALLAS CM",
            "real_kode": "DALLAS",
            "warna": "CREAM",
            "gambar": "JBUU8K_Dallas_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1267",
            "kode": "DALLAS GY",
            "real_kode": "DALLAS",
            "warna": "GREY",
            "gambar": "TS0F98_Dallas_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1272",
            "kode": "LEICESTER GN",
            "real_kode": "LEICESTER",
            "warna": "GREEN",
            "gambar": "7KL1YM_leicester_green_(FILEminimizer).jpg.jpg",
            "mockup": "9C32DS_mock_interior_Unnamed_Space-842.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1273",
            "kode": "LEICESTER BL",
            "real_kode": "LEICESTER",
            "warna": "BLUE",
            "gambar": "W2XNZV_leicester_blue_(FILEminimizer).jpg.jpg",
            "mockup": "KZ45P5_mock_interior_Unnamed_Space-843.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1276",
            "kode": "TORONTO CM",
            "real_kode": "TORONTO",
            "warna": "CREAM",
            "gambar": "Y2L2II_Toronto_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1277",
            "kode": "TORONTO GY",
            "real_kode": "TORONTO",
            "warna": "GREY",
            "gambar": "Q0Q863_Toronto_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1280",
            "kode": "AUCKLAND BN",
            "real_kode": "AUCKLAND",
            "warna": "BROWN",
            "gambar": "T3KM6C_AUCKLAND_BN_copy_(FILEminimizer).jpg.jpg",
            "mockup": "8SH9PH_mock_4040_AUCKLAND_BN_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1281",
            "kode": "AUCKLAND GY",
            "real_kode": "AUCKLAND",
            "warna": "GREY",
            "gambar": "Y6Q464_AUCKLAND_GY_copy_(FILEminimizer).jpg.jpg",
            "mockup": "2S66GG_mock_4040_AUCKLAND_GY_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1282",
            "kode": "NAPOLEON GY",
            "real_kode": "NAPOLEON",
            "warna": "GREY",
            "gambar": "QB1MNY_Napoleon_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1283",
            "kode": "GLADIATOR BN",
            "real_kode": "GLADIATOR",
            "warna": "BROWN",
            "gambar": "R9J9HP_Gladiator_adj_5_copy_(FILEminimizer).jpg.jpg",
            "mockup": "IN3Q3P_mock_Gladi.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1286",
            "kode": "7711 PK",
            "real_kode": "7711",
            "warna": "Pink",
            "gambar": "EDK8XT_AR_7711_PK.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1288",
            "kode": "ISTANBUL BL",
            "real_kode": "ISTANBUL",
            "warna": "Blue",
            "gambar": "0M0XBD_istanbul_blue.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1289",
            "kode": "ISTANBUL GN",
            "real_kode": "ISTANBUL",
            "warna": "Green",
            "gambar": "7GM6A2_istanbul_green.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1290",
            "kode": "ISTANBUL BG",
            "real_kode": "ISTANBUL",
            "warna": "Beige",
            "gambar": "XNL6LD_istanbul_beige.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1291",
            "kode": "ISTANBUL BN",
            "real_kode": "ISTANBUL",
            "warna": "Brown",
            "gambar": "R6Q1R2_istanbul_brown_new.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1292",
            "kode": "LEICESTER GY",
            "real_kode": "LEICESTER",
            "warna": "Grey",
            "gambar": "UTNS1N_leicester_grey.jpg.jpg",
            "mockup": "Y55P4X_mock_interior_Unnamed_Space-845.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1294",
            "kode": "ACROPOLIS GY",
            "real_kode": "ACROPOLIS",
            "warna": "Grey",
            "gambar": "SILNR5_Acropolis_GY.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1301",
            "kode": "MEDELLIN CM",
            "real_kode": "MEDELLIN",
            "warna": "Cream",
            "gambar": "VOERFA_MEDELLIN_CM.jpg.jpg",
            "mockup": "O6P8XO_mock_4040_MEDELLIN_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1302",
            "kode": "MEDELLIN GY",
            "real_kode": "MEDELLIN",
            "warna": "Grey",
            "gambar": "KU4FXR_MEDELLIN_GY.jpg.jpg",
            "mockup": "CJPBXU_mock_4040_MEDELLIN_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1309",
            "kode": "ALMARIA WT",
            "real_kode": "ALMARIA",
            "warna": "White",
            "gambar": "Q45FVH_Almaria_WT.jpg.jpg",
            "mockup": "WT8RIQ_mock_Almaria_WT_m1_copy.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1310",
            "kode": "SALVADOR BG",
            "real_kode": "SALVADOR",
            "warna": "BEIGE",
            "gambar": "X5R738_salvador_beige_(FILEminimizer).jpg.jpg",
            "mockup": "1AKUZ2_mock_interior_Unnamed_Space-863.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1313",
            "kode": "SALVADOR BL",
            "real_kode": "SALVADOR",
            "warna": "BLUE",
            "gambar": "J67X49_salvador_blue_jpg.jpg.jpg",
            "mockup": "454QPE_mock_interior_Unnamed_Space-862.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1314",
            "kode": "SALVADOR GN",
            "real_kode": "SALVADOR",
            "warna": "GREEN",
            "gambar": "SKNSIV_salvador_green_jpg_(FILEminimizer).jpg.jpg",
            "mockup": "SDGPQI_mock_interior_Unnamed_Space-860.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1315",
            "kode": "SALVADOR GY",
            "real_kode": "SALVADOR",
            "warna": "GREY",
            "gambar": "N1351I_salvador_grey_profil_jpg_(FILEminimizer).jpg.jpg",
            "mockup": "YXS317_mock_interior_Unnamed_Space-859.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1316",
            "kode": "SALVADOR BN",
            "real_kode": "SALVADOR",
            "warna": "BROWN",
            "gambar": "9UTLUV_salvador_brown_jpg_(FILEminimizer).jpg.jpg",
            "mockup": "YDWNTD_mock_interior_Unnamed_Space-861.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1332",
            "kode": "TORONTO BN",
            "real_kode": "TORONTO",
            "warna": "BROWN",
            "gambar": "SMMC38_Toronto_BN_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1333",
            "kode": "TORONTO BL",
            "real_kode": "TORONTO",
            "warna": "BLUE",
            "gambar": "A3FH8Z_Toronto_BL_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1334",
            "kode": "ALLEGRA DBN",
            "real_kode": "ALLEGRA",
            "warna": "DARK BROWN",
            "gambar": "EUXF91_Allegra_Dark_Brown_(FILEminimizer).png.png",
            "mockup": "W5E03V_mock_ALLGRA_DB.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1335",
            "kode": "ALLEGRA LBN",
            "real_kode": "ALLEGRA",
            "warna": "LIGHT BROWN",
            "gambar": "R1H74T_Allegra_Light_Brown_(FILEminimizer).png.png",
            "mockup": "K3VMIY_mock_ALLEGRA_LB.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1336",
            "kode": "ALLEGRA BG",
            "real_kode": "ALLEGRA",
            "warna": "BEIGE",
            "gambar": "4MR7G4_Allegra_Bg_(FILEminimizer).png.png",
            "mockup": "CU2CKJ_mock_ALLEGRA_BG.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1337",
            "kode": "INDIANA DBN",
            "real_kode": "INDIANA",
            "warna": "DARK BROWN",
            "gambar": "QQ4KJI_INDIANA_DARK_BROWN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1338",
            "kode": "INDIANA LBN",
            "real_kode": "INDIANA",
            "warna": "LIGHT BROWN",
            "gambar": "51XFA9_INDIANA_LIGHT_BROWN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1339",
            "kode": "INDIANA BG",
            "real_kode": "INDIANA",
            "warna": "BEIGE",
            "gambar": "FK6E5X_INDIANA_BEIGE_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1344",
            "kode": "HOUSTON CM",
            "real_kode": "HOUSTON",
            "warna": "CREAM",
            "gambar": "Y0LOQT_Houston_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1345",
            "kode": "HOUSTON GY",
            "real_kode": "HOUSTON",
            "warna": "GREY",
            "gambar": "7ODK6L_Houston_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1346",
            "kode": "KAIRO GY",
            "real_kode": "KAIRO",
            "warna": "GREY",
            "gambar": "QV9I7C_Kairo_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1347",
            "kode": "SEVILLE BG",
            "real_kode": "SEVILLE",
            "warna": "BEIGE",
            "gambar": "MEV9IE_SEVILLE_BG_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1348",
            "kode": "TAHITI BN",
            "real_kode": "TAHITI",
            "warna": "BROWN",
            "gambar": "C70RM7_Tahiti_BN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1350",
            "kode": "DUBLIN GY",
            "real_kode": "DUBLIN",
            "warna": "GREY",
            "gambar": "6LH1U8_DUBLIN_GREY_REV_2_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1351",
            "kode": "COLUMBIA BN",
            "real_kode": "COLUMBIA",
            "warna": "BROWN",
            "gambar": "WR9HC5_COLUMBIA_BN_(FILEminimizer).jpg.jpg",
            "mockup": "2W1JRV_mock_4040_COLUMBIA_BN.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1352",
            "kode": "COLUMBIA GY",
            "real_kode": "COLUMBIA",
            "warna": "GREY",
            "gambar": "8HWBIV_COLUMBIA_GY_(FILEminimizer).jpg.jpg",
            "mockup": "4S5OEU_mock_4040_COLUMBIA_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1385",
            "kode": "HELSINKI CM",
            "real_kode": "HELSINKI",
            "warna": "CREAM",
            "gambar": "MRQGOC_HELSINKI_CM_(FILEminimizer).jpg.jpg",
            "mockup": "WCVLKT_mock_v2_ok_Unnamed_Space-66.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1386",
            "kode": "HELSINKI GY",
            "real_kode": "HELSINKI",
            "warna": "GREY",
            "gambar": "ODT1H6_Helsinki_GY_(FILEminimizer).png.png",
            "mockup": "7ZDRQK_mock_v2_ok_Unnamed_Space-65.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1389",
            "kode": "ANTALYA BL",
            "real_kode": "ANTALYA",
            "warna": "BLUE",
            "gambar": "L23IX2_Antalya_BL_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1390",
            "kode": "ANTALYA BN",
            "real_kode": "ANTALYA",
            "warna": "BROWN",
            "gambar": "8QRGCK_Antalya_BN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1391",
            "kode": "ANTALYA GY",
            "real_kode": "ANTALYA",
            "warna": "GREY",
            "gambar": "19Z93F_Antalya_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1392",
            "kode": "8833  CM",
            "real_kode": "8833",
            "warna": "CREAM",
            "gambar": "S9AVAI_AR_8833_CM_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1393",
            "kode": "8833 GY",
            "real_kode": "8833",
            "warna": "GREY",
            "gambar": "31R9H9_AR_8833_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1403",
            "kode": "DAVOS BN",
            "real_kode": "DAVOS",
            "warna": "BROWN",
            "gambar": "D6699E_Davos_BG_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1404",
            "kode": "DAVOS DGY",
            "real_kode": "DAVOS",
            "warna": "DARK GREY",
            "gambar": "UXC3R5_Davos_DGY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1405",
            "kode": "INDIANA YL",
            "real_kode": "INDIANA",
            "warna": "YELLOW",
            "gambar": "ISCDF4_Indiana_YL_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1406",
            "kode": "INDIANA GY",
            "real_kode": "INDIANA",
            "warna": "GREY",
            "gambar": "50SXJI_Indiana_GY_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1411",
            "kode": "NICE CM",
            "real_kode": "NICE",
            "warna": "CREAM",
            "gambar": "97BSOM_NICE_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1412",
            "kode": "NICE GY",
            "real_kode": "NICE",
            "warna": "GREY",
            "gambar": "9PDUBE_NICE_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1413",
            "kode": "LYON CM",
            "real_kode": "LYON",
            "warna": "CREAM",
            "gambar": "LBIX0F_LYON_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1414",
            "kode": "LYON GY",
            "real_kode": "LYON",
            "warna": "GREY",
            "gambar": "C6AGH9_LYON_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1417",
            "kode": "CARIBIA GN",
            "real_kode": "CARIBIA",
            "warna": "GREEN",
            "gambar": "1VGZVQ_caribia_Green_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1418",
            "kode": "CARIBIA GY",
            "real_kode": "CARIBIA",
            "warna": "GREY",
            "gambar": "2R9BYG_caribia_gy_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1419",
            "kode": "CARIBIA BL",
            "real_kode": "CARIBIA",
            "warna": "BLUE",
            "gambar": "SWI0JQ_caribia_Blue_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1420",
            "kode": "CARIBIA BG",
            "real_kode": "CARIBIA",
            "warna": "BEIGE",
            "gambar": "S5K8GB_caribia_Beige_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1423",
            "kode": "ANDROMEDA BN",
            "real_kode": "ANDROMEDA",
            "warna": "BROWN",
            "gambar": "SWEI49_Andromeda_BN_(2)_(FILEminimizer).jpeg.jpeg",
            "mockup": "TIEB1R_mock_4040_ANDROMEDA_BN_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1424",
            "kode": "ANDROMEDA GY",
            "real_kode": "ANDROMEDA",
            "warna": "GREY",
            "gambar": "BHBMP9_Andromeda_GY_(2)_(FILEminimizer).jpeg.jpeg",
            "mockup": "G9WMNP_mock_4040_ANDROMEDA_GY_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1435",
            "kode": "ZARAGOZA BL",
            "real_kode": "ZARAGOZA",
            "warna": "BLUE",
            "gambar": "Z9Q2JV_ZARAGOZA_BLUE_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1436",
            "kode": "SHAKIRA BN",
            "real_kode": "SHAKIRA",
            "warna": "BROWN",
            "gambar": "GD2R30_Shakira_BN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1437",
            "kode": "SHAKIRA GN",
            "real_kode": "SHAKIRA",
            "warna": "GREEN",
            "gambar": "C157BA_Shakira_GN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1457",
            "kode": "ACROPOLIS WT",
            "real_kode": "ACROPOLIS",
            "warna": "WHITE",
            "gambar": "DTYI9T_ACROPOLIS_WT_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1461",
            "kode": "INDIANA CM",
            "real_kode": "INDIANA",
            "warna": "CREAM",
            "gambar": "RZJGEE_Indiana_CM_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "1462",
            "kode": "ANTALYA GN",
            "real_kode": "ANTALYA",
            "warna": "GREEN",
            "gambar": "YMVV06_Antalya_GN_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1463",
            "kode": "PADMA_OLD BG",
            "real_kode": "PADMA_OLD",
            "warna": "BEIGE",
            "gambar": "F8EU7D_PADMA_BG_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1464",
            "kode": "PADMA_OLD GY",
            "real_kode": "PADMA_OLD",
            "warna": "GREY",
            "gambar": "IFLZRS_PADMA_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1465",
            "kode": "PADMA_OLD GN",
            "real_kode": "PADMA_OLD",
            "warna": "GREEN",
            "gambar": "HG1W1O_PADMA_GN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1466",
            "kode": "PADMA_OLD BL",
            "real_kode": "PADMA_OLD",
            "warna": "BLUE",
            "gambar": "29AWLD_PADMA_BL_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1467",
            "kode": "MORENO BN",
            "real_kode": "MORENO",
            "warna": "BROWN",
            "gambar": "20HPY9_MORENO_BN_.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1468",
            "kode": "MORENO BK",
            "real_kode": "MORENO",
            "warna": "BLACK",
            "gambar": "UT2IZL_MORENO_BK.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1469",
            "kode": "MORENO GY",
            "real_kode": "MORENO",
            "warna": "GREY",
            "gambar": "DPKC6Z_MORENO_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1470",
            "kode": "SHAKIRA BL",
            "real_kode": "SHAKIRA",
            "warna": "BLUE",
            "gambar": "PS0HND_Shakira_BL_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1471",
            "kode": "SHAKIRA GY",
            "real_kode": "SHAKIRA",
            "warna": "GREY",
            "gambar": "YVJFIH_Shakira_GY_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1472",
            "kode": "MAJESTIC GY",
            "real_kode": "MAJESTIC",
            "warna": "GREY",
            "gambar": "12ES0S_Majestic_GY_(FILEminimizer).jpeg.jpeg",
            "mockup": "5WS5QH_mock_4040_MAJESTIC_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1473",
            "kode": "MAJESTIC BN",
            "real_kode": "MAJESTIC",
            "warna": "BROWN",
            "gambar": "4DU0WL_Majestic_BN_(FILEminimizer).jpeg.jpeg",
            "mockup": "S6FOXW_mock_4040_MAJESTIC_BN_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1474",
            "kode": "HARVEST DBN",
            "real_kode": "HARVEST",
            "warna": "DARK BROWN",
            "gambar": "AVCW0R_Harvest_DBN_(FILEminimizer).jpeg.jpeg",
            "mockup": "5EW2JD_mock_4040_HARVEST_DBN.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1489",
            "kode": "RENNES BL",
            "real_kode": "RENNES",
            "warna": "BLUE",
            "gambar": "OUMWDF_RENNES_BL_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1490",
            "kode": "RENNES CM",
            "real_kode": "RENNES",
            "warna": "CREAM",
            "gambar": "216AH3_RENNES_CM_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1491",
            "kode": "RENNES GY",
            "real_kode": "RENNES",
            "warna": "GREY",
            "gambar": "NFGWP4_RENNES_GY_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1492",
            "kode": "RENNES GN",
            "real_kode": "RENNES",
            "warna": "GREEN",
            "gambar": "DTFCY4_RENNES_GN_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1493",
            "kode": "LYON BL",
            "real_kode": "LYON",
            "warna": "BLUE",
            "gambar": "H6PYYB_LYON_BL_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1499",
            "kode": "8855 CM",
            "real_kode": "8855",
            "warna": "CREAM",
            "gambar": "TAW393_AR_8855_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1500",
            "kode": "8855 GY",
            "real_kode": "8855",
            "warna": "GREY",
            "gambar": "1YOOIZ_AR_8855_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1501",
            "kode": "8866 CM",
            "real_kode": "8866",
            "warna": "CREAM",
            "gambar": "1LCM40_AR_8866_CM_(FILEminimizer).png.png",
            "mockup": "ZQR7KE_mock_interior_Unnamed_Space-810.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1502",
            "kode": "8866 GY",
            "real_kode": "8866",
            "warna": "GREY",
            "gambar": "GZ0L0C_AR_8866_GY_(FILEminimizer).png.png",
            "mockup": "0NW3TH_mock_interior_Unnamed_Space-811.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1505",
            "kode": "7722 PK",
            "real_kode": "7722",
            "warna": "PINK",
            "gambar": "P3ACFJ_AR_7722_PK_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1508",
            "kode": "AR 8877 CM",
            "real_kode": "AR",
            "warna": "CREAM",
            "gambar": "AGQXP2_AR_8877_CM_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1509",
            "kode": "AR 8877 GY",
            "real_kode": "AR",
            "warna": "GREY",
            "gambar": "JOW0QN_AR_8877_GY_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1524",
            "kode": "WYNONA BL",
            "real_kode": "WYNONA",
            "warna": "BLUE",
            "gambar": "WP6LLY_WYNONA_BL_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1525",
            "kode": "WYNONA BG",
            "real_kode": "WYNONA",
            "warna": "BEIGE",
            "gambar": "51W2TW_WYNONA_BG_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1526",
            "kode": "WYNONA GN",
            "real_kode": "WYNONA",
            "warna": "GREEN",
            "gambar": "F3X0I2_WYNONA_GN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1527",
            "kode": "WYNONA GY",
            "real_kode": "WYNONA",
            "warna": "GREY",
            "gambar": "QC7Z57_WYNONA_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1528",
            "kode": "DUBAI BL",
            "real_kode": "DUBAI",
            "warna": "BLUE",
            "gambar": "CMH9TO_Dubai_blue_(FILEminimizer).jpeg.jpeg",
            "mockup": "1LZCZH_mock_4040_DUBAI_BL_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1529",
            "kode": "DUBAI BN",
            "real_kode": "DUBAI",
            "warna": "BROWN",
            "gambar": "SPXVUK_Dubai_brown_(FILEminimizer).jpeg.jpeg",
            "mockup": "2MHSIB_mock_4040_DUBAI_BN_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1530",
            "kode": "DUBAI GY",
            "real_kode": "DUBAI",
            "warna": "GREY",
            "gambar": "TJ5HV1_Dubai_Grey_(FILEminimizer).jpeg.jpeg",
            "mockup": "FX3079_mock_4040_DUBAI_GY_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1534",
            "kode": "CARIBBEAN BN",
            "real_kode": "CARIBBEAN",
            "warna": "BROWN",
            "gambar": "1S5CEA_Caribbean_BN_(FILEminimizer).png.png",
            "mockup": "E2S26Y_mock_interior_Unnamed_Space-815.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1535",
            "kode": "CARIBBEAN GY",
            "real_kode": "CARIBBEAN",
            "warna": "GREY",
            "gambar": "TYLTGK_Caribbean_GY_(FILEminimizer).png.png",
            "mockup": "QLJ2JW_mock_interior_Unnamed_Space-814.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1539",
            "kode": "KAIRO GN",
            "real_kode": "KAIRO",
            "warna": "GREEN",
            "gambar": "4DG8F0_Kairo_GN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1575",
            "kode": "LYODRA BG",
            "real_kode": "LYODRA",
            "warna": "BEIGE",
            "gambar": "765INS_LYODRA_BG_(FILEminimizer).png.png",
            "mockup": "6C2V8A_mock_interior_Unnamed_Space-833.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1586",
            "kode": "DUBAI GN",
            "real_kode": "DUBAI",
            "warna": "GREEN",
            "gambar": "0VULU6_DUBAI_GN_(FILEminimizer).jpg.jpg",
            "mockup": "EI9TJE_mock_4040_DUBAI_GN_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1595",
            "kode": "LYODRA GN",
            "real_kode": "LYODRA",
            "warna": "GREEN",
            "gambar": "6HAEBY_LYODRA_GN_(FILEminimizer).jpeg.jpeg",
            "mockup": "7ECJ5K_mock_interior_Unnamed_Space-834.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1650",
            "kode": "9919 CM",
            "real_kode": "9919",
            "warna": "CREAM",
            "gambar": "OO3901_AR_9919_CM_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1651",
            "kode": "9919 GY",
            "real_kode": "9919",
            "warna": "GREY",
            "gambar": "2RLSGF_AR_9919_GY_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1652",
            "kode": "88818 CM",
            "real_kode": "88818",
            "warna": "CREAM",
            "gambar": "9NQ045_AR_88818_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1653",
            "kode": "88818 GY",
            "real_kode": "88818",
            "warna": "GREY",
            "gambar": "31CJ46_AR_88818_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1654",
            "kode": "88828 CM",
            "real_kode": "88828",
            "warna": "CREAM",
            "gambar": "M6QZ14_AR_88828_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1655",
            "kode": "88828 GY",
            "real_kode": "88828",
            "warna": "GREY",
            "gambar": "M4R4CZ_AR_88828_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1656",
            "kode": "88838 CM",
            "real_kode": "88838",
            "warna": "CREAM",
            "gambar": "3IG22E_AR_88838_CM_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1657",
            "kode": "88838 GY",
            "real_kode": "88838",
            "warna": "GREY",
            "gambar": "R3BYJO_AR_88838_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1658",
            "kode": "88858 CM",
            "real_kode": "88858",
            "warna": "CREAM",
            "gambar": "IMWDJ4_AR_88858_CM_(FILEminimizer).png.png",
            "mockup": "5CR4Y4_mock_interior_Unnamed_Space-821.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1659",
            "kode": "88858 GY",
            "real_kode": "88858",
            "warna": "GREY",
            "gambar": "BGX9T3_AR_88858_GY_(FILEminimizer).png.png",
            "mockup": "HWVQ9S_mock_interior_Unnamed_Space-820.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1688",
            "kode": "COASTAL BN",
            "real_kode": "COASTAL",
            "warna": "BROWN",
            "gambar": "6EAQEP_Coastal_BN_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1689",
            "kode": "COASTAL GY",
            "real_kode": "COASTAL",
            "warna": "GREY",
            "gambar": "T8EI24_Coastal_GY_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1714",
            "kode": "8877 BG",
            "real_kode": "8877",
            "warna": "BEIGE",
            "gambar": "GJFXEZ_8877_BG.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1715",
            "kode": "8877 GN",
            "real_kode": "8877",
            "warna": "GREEN",
            "gambar": "CWCG1G_8877_GN.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1716",
            "kode": "8855 BG",
            "real_kode": "8855",
            "warna": "BEIGE",
            "gambar": "5MK8VS_8855_BG.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1717",
            "kode": "8855 GN",
            "real_kode": "8855",
            "warna": "GREEN",
            "gambar": "4V3G4H_8855_GN.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1726",
            "kode": "MANDALAY BN",
            "real_kode": "MANDALAY",
            "warna": "BROWN",
            "gambar": "XG7E0B_Mandalay_BN.jpeg.jpeg",
            "mockup": "4VTE2O_mock_interior_Unnamed_Space-837.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1727",
            "kode": "MANDALAY GY",
            "real_kode": "MANDALAY",
            "warna": "GREY",
            "gambar": "4TV9R4_Mandalay_GY_(FILEminimizer).jpeg.jpeg",
            "mockup": "TIWM0Q_mock_interior_Unnamed_Space-836_(1).jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1733",
            "kode": "99919 CM",
            "real_kode": "99919",
            "warna": "CREAM",
            "gambar": "PJNUOR_WhatsApp_Image_2021-09-14_at_08.59.49.jpeg.jpeg",
            "mockup": "PRGFU7_mock_4040_AR_99919_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1734",
            "kode": "99919 GY",
            "real_kode": "99919",
            "warna": "GREY",
            "gambar": "6CUC5L_WhatsApp_Image_2021-09-14_at_08.59.49_(1).jpeg.jpeg",
            "mockup": "AS5M1N_mock_4040_AR_99919_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1739",
            "kode": "99959  GY",
            "real_kode": "99959",
            "warna": "GREY",
            "gambar": "CARYGT_WhatsApp_Image_2021-09-22_at_16.07.18_(FILEminimizer).jpeg.jpeg",
            "mockup": "LN93DV_mock_4040_AR_99959_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1740",
            "kode": "99959 CM",
            "real_kode": "99959",
            "warna": "CREAM",
            "gambar": "2ZUJGY_WhatsApp_Image_2021-09-22_at_16.07.18_(1)_(FILEminimizer).jpeg.jpeg",
            "mockup": "SGWYX9_mock_4040_AR_99959_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1741",
            "kode": "99969 GY",
            "real_kode": "99969",
            "warna": "GREY",
            "gambar": "NCQ4EL_WhatsApp_Image_2021-09-22_at_16.07.19_(FILEminimizer).jpeg.jpeg",
            "mockup": "F6ST6C_mock_4040_AR_99969_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1742",
            "kode": "99969 CM",
            "real_kode": "99969",
            "warna": "CREAM",
            "gambar": "TVIA7H_WhatsApp_Image_2021-09-22_at_16.07.19_(1)_(FILEminimizer).jpeg.jpeg",
            "mockup": "R6476L_mock_4040_AR_99969_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1743",
            "kode": "88868 GY",
            "real_kode": "88868",
            "warna": "GREY",
            "gambar": "0M202L_88868_Gy_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1744",
            "kode": "88868 CM",
            "real_kode": "88868",
            "warna": "CREAM",
            "gambar": "Q0TNYJ_88868_Cm_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1745",
            "kode": "99929 GY",
            "real_kode": "99929",
            "warna": "GREY",
            "gambar": "JJFVY2_WhatsApp_Image_2021-10-06_at_16.05.19_(1).jpeg.jpeg",
            "mockup": "J5M9YB_mock_4040_AR_99929_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1746",
            "kode": "99929 CM",
            "real_kode": "99929",
            "warna": "CREAM",
            "gambar": "CZG6EQ_WhatsApp_Image_2021-10-06_at_16.05.19.jpeg.jpeg",
            "mockup": "VW0TYC_mock_4040_AR_99929_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1747",
            "kode": "99939 CM",
            "real_kode": "99939",
            "warna": "CREAM",
            "gambar": "KSFQWU_WhatsApp_Image_2021-09-24_at_16.39.11_(1)_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1748",
            "kode": "99939 GY",
            "real_kode": "99939",
            "warna": "GREY",
            "gambar": "YTK5V0_WhatsApp_Image_2021-09-24_at_16.39.11_(FILEminimizer).jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1760",
            "kode": "MURCIA BL",
            "real_kode": "MURCIA",
            "warna": "BLUE",
            "gambar": "9H7AT6_MURCIA_BL_(FILEminimizer).png.png",
            "mockup": "HR78BE_mock_v2_ok_Unnamed_Space-53.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1761",
            "kode": "MURCIA BG",
            "real_kode": "MURCIA",
            "warna": "BEIGE",
            "gambar": "0AB0FX_MURCIA_BG_(FILEminimizer).png.png",
            "mockup": "DR85SZ_mock_v2_ok_Unnamed_Space-52.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1768",
            "kode": "NAPLES CM",
            "real_kode": "NAPLES",
            "warna": "CREAM",
            "gambar": "L5IB49_NAPLES_CM_(FILEminimizer).png.png",
            "mockup": "UUEJPS_mock_NAPLES_CM.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1769",
            "kode": "NAPLES GY",
            "real_kode": "NAPLES",
            "warna": "GREY",
            "gambar": "X9CIZ9_NAPLES_GY_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1773",
            "kode": "99979 CM",
            "real_kode": "99979",
            "warna": "CREAM",
            "gambar": "BAQCA9_WhatsApp_Image_2021-10-12_at_16.17.34.jpeg.jpeg",
            "mockup": "Q86636_mock_4040_AR_99979_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1774",
            "kode": "99979 GY",
            "real_kode": "99979",
            "warna": "GREY",
            "gambar": "IT4KDH_WhatsApp_Image_2021-10-12_at_16.17.35.jpeg.jpeg",
            "mockup": "YJZYTK_mock_4040_AR_99979_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1777",
            "kode": "99989 CM",
            "real_kode": "99989",
            "warna": "CREAM",
            "gambar": "A9AXV7_99989_CM.jpeg.jpeg",
            "mockup": "8VI8FZ_mock_4040_AR_99989_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1778",
            "kode": "99989 GY",
            "real_kode": "99989",
            "warna": "GREY",
            "gambar": "H5GFKZ_99989_GY.jpeg.jpeg",
            "mockup": "4W5Z9Z_mock_4040_AR_99989_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1799",
            "kode": "DUBROVNIK GY",
            "real_kode": "DUBROVNIK",
            "warna": "GREY",
            "gambar": "0YCHCV_DUBROVNIK_GY-min.png.png",
            "mockup": "V3HTWA_mock_4040_DUBROVNIK_GY_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1800",
            "kode": "DUBROVNIK BN",
            "real_kode": "DUBROVNIK",
            "warna": "BROWN",
            "gambar": "F69FUJ_DUBROVNIK_BR-min.png.png",
            "mockup": "976ONB_mock_4040_DUBROVNIK_BN_MOCKUP.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1809",
            "kode": "MURCIA GN",
            "real_kode": "MURCIA",
            "warna": "GREEN",
            "gambar": "YHABMR_MURCIA_GN_(FILEminimizer).jpg.jpg",
            "mockup": "C6ZWQU_mock_v2_ok_Unnamed_Space-55.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1810",
            "kode": "ZARAGOZA GN",
            "real_kode": "ZARAGOZA",
            "warna": "GREEN",
            "gambar": "M4DCFJ_ZARAGOZA_GN_(FILEminimizer).png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1827",
            "kode": "ELIAS BN",
            "real_kode": "ELIAS",
            "warna": "BROWN",
            "gambar": "VWOCF5_ELIAS_BN_(FILEminimizer)-min.png.png",
            "mockup": "7X69LJ_mock_interior_Unnamed_Space-819.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1828",
            "kode": "ELIAS GY",
            "real_kode": "ELIAS",
            "warna": "GREY",
            "gambar": "ZGVXX8_ELIAS_gy_(FILEminimizer)-min.png.png",
            "mockup": "WFXJWI_mock_interior_Unnamed_Space-817.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1829",
            "kode": "ELIAS BL",
            "real_kode": "ELIAS",
            "warna": "BLUE",
            "gambar": "MVNNS9_ELIAS_BL_(FILEminimizer)-min.png.png",
            "mockup": "4TZG15_mock_interior_Unnamed_Space-818.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "1834",
            "kode": "9959 CM",
            "real_kode": "9959",
            "warna": "CREAM",
            "gambar": "8PPZLX_9959_BG.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1835",
            "kode": "9959 GY",
            "real_kode": "9959",
            "warna": "GREY",
            "gambar": "8MSE18_9959.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1836",
            "kode": "9929 CM",
            "real_kode": "9929",
            "warna": "CREAM",
            "gambar": "JFX5LP_9929.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1837",
            "kode": "9929 GY",
            "real_kode": "9929",
            "warna": "GREY",
            "gambar": "HZXFZJ_9929_GY.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1838",
            "kode": "9939 CM",
            "real_kode": "9939",
            "warna": "CREAM",
            "gambar": "06C7NR_9939.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1839",
            "kode": "9939 GY",
            "real_kode": "9939",
            "warna": "GREY",
            "gambar": "EYR6QY_9939_GY.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1840",
            "kode": "9939 GN",
            "real_kode": "9939",
            "warna": "GREEN",
            "gambar": "G15RFC_WhatsApp_Image_2021-12-30_at_09.33.18.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1841",
            "kode": "9939 BL",
            "real_kode": "9939",
            "warna": "BLUE",
            "gambar": "3QGST6_WhatsApp_Image_2021-12-30_at_09.33.20.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1842",
            "kode": "9939 PK",
            "real_kode": "9939",
            "warna": "PINK",
            "gambar": "4ZXKAC_WhatsApp_Image_2021-12-30_at_09.33.26.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1843",
            "kode": "MURCIA GY",
            "real_kode": "MURCIA",
            "warna": "GREY",
            "gambar": "0434JC_MURCIA_gy_(FILEminimizer).jpg.jpg",
            "mockup": "8KB8L7_mock_v2_ok_Unnamed_Space-56.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1844",
            "kode": "8855 BL",
            "real_kode": "8855",
            "warna": "BLUE",
            "gambar": "TAVVHA_AR_8855_BL_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1845",
            "kode": "GIRALDA BG",
            "real_kode": "GIRALDA",
            "warna": "BEIGE",
            "gambar": "HI4SI3_GIRALDA_BG_(FILEminimizer)-min.png.png",
            "mockup": "P7FGDS_mock_amb_polonia_Beige.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1846",
            "kode": "GIRALDA GN",
            "real_kode": "GIRALDA",
            "warna": "GREEN",
            "gambar": "HBEYNY_GIRALDA_GN_(FILEminimizer)-min.png.png",
            "mockup": "I3PJ06_mock_amb_polonia_green.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1847",
            "kode": "GIRALDA GY",
            "real_kode": "GIRALDA",
            "warna": "GREY",
            "gambar": "KHUP89_GIRALDA_GY-min.png.png",
            "mockup": "RFEU96_mock_amb_polonia_grey.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1848",
            "kode": "GIRALDA BL",
            "real_kode": "GIRALDA",
            "warna": "BLUE",
            "gambar": "1CEUQI_GIRALDA_BL_(FILEminimizer)-min.png.png",
            "mockup": "AN681V_mock_amb_polonia_blue.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1870",
            "kode": "BOSPHORUS BG",
            "real_kode": "BOSPHORUS",
            "warna": "BEIGE",
            "gambar": "A34QWB_BOSPHORUS_BG_(FILEminimizer).png.png",
            "mockup": "IVBSTD_mock_BOSPHORUS_Beige.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1871",
            "kode": "BOSPHORUS GY",
            "real_kode": "BOSPHORUS",
            "warna": "GREY",
            "gambar": "U94DMX_BOSPHORUS_GY_(FILEminimizer).png.png",
            "mockup": "R4J68N_mock_BOSPHORUS_Grey.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1872",
            "kode": "BOSPHORUS GN",
            "real_kode": "BOSPHORUS",
            "warna": "GREEN",
            "gambar": "VF55SR_BOSPHORUS_GN_(FILEminimizer).png.png",
            "mockup": "7SL5R5_mock_ANANTARA_Green.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1873",
            "kode": "BOSPHORUS BL",
            "real_kode": "BOSPHORUS",
            "warna": "BLUE",
            "gambar": "Z0OGRP_BOSPHORUS_BL_(FILEminimizer).png.png",
            "mockup": "GOQ4UD_mock_BOSPHORUS_Blue.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1874",
            "kode": "9959 BG",
            "real_kode": "9959",
            "warna": "BEIGE",
            "gambar": "56EAUR_9959_BG.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1875",
            "kode": "9959 BL",
            "real_kode": "9959",
            "warna": "BLUE",
            "gambar": "NNQHGS_9959_BL.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1876",
            "kode": "9959 GN",
            "real_kode": "9959",
            "warna": "GREEN",
            "gambar": "Q48E7Q_9959_GN.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1880",
            "kode": "TIGRIS BG",
            "real_kode": "TIGRIS",
            "warna": "BEIGE",
            "gambar": "B6L6XC_TIGRIS_BG_(FILEminimizer)-min.png.png",
            "mockup": "T9HBEQ_mock_tigris_bg.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1881",
            "kode": "TIGRIS GY",
            "real_kode": "TIGRIS",
            "warna": "GREY",
            "gambar": "P55GC6_TIGRIS_GY-min.png.png",
            "mockup": "TUBODZ_mock_Screen_Shot_2022-12-13_at_16.19.33.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1882",
            "kode": "TIGRIS GN",
            "real_kode": "TIGRIS",
            "warna": "GREEN",
            "gambar": "FG6KM4_TIGRIS_GN_(FILEminimizer)-min.png.png",
            "mockup": "8A5EBH_mock_Screen_Shot_2022-12-19_at_15.59.07.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1883",
            "kode": "TIGRIS BL",
            "real_kode": "TIGRIS",
            "warna": "BLUE",
            "gambar": "LW0ZM3_TIGRIS_BL_(FILEminimizer)-min.png.png",
            "mockup": "B0HO7S_mock_2_(1).jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1899",
            "kode": "AMANDARA BG",
            "real_kode": "AMANDARA",
            "warna": "BEIGE",
            "gambar": "3YZ8GX_AMANDARA_BG_(FILEminimizer).jpg.jpg",
            "mockup": "602HCW_mock_AMANDARA_Beige.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1900",
            "kode": "AMANDARA GY",
            "real_kode": "AMANDARA",
            "warna": "GREY",
            "gambar": "9A2ER4_AMANDARA_GY_(FILEminimizer).jpg.jpg",
            "mockup": "9OOUOC_mock_AMANDARA_Grey.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1901",
            "kode": "AMANDARA BL",
            "real_kode": "AMANDARA",
            "warna": "BLUE",
            "gambar": "5C9PPE_AMANDARA_BL_(FILEminimizer).jpg.jpg",
            "mockup": "A1I28F_mock_AMANDARA_Blue.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1902",
            "kode": "AMANDARA GN",
            "real_kode": "AMANDARA",
            "warna": "GREEN",
            "gambar": "Z41QLP_AMANDARA_GN_(FILEminimizer).jpg.jpg",
            "mockup": "VA74TU_mock_AMANDARA_Green.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1903",
            "kode": "ANANTARA BG",
            "real_kode": "ANANTARA",
            "warna": "BEIGE",
            "gambar": "JFMFDY_ANANTARA_BG_(FILEminimizer).jpg.jpg",
            "mockup": "LH3AGI_mock_Amb_Visio_Beige.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1904",
            "kode": "ANANTARA GY",
            "real_kode": "ANANTARA",
            "warna": "GREY",
            "gambar": "9OH32C_ANANTARA_GY_(FILEminimizer).jpg.jpg",
            "mockup": "H2E7ZV_mock_ANANTARA_Grey.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1905",
            "kode": "ANANTARA BL",
            "real_kode": "ANANTARA",
            "warna": "BLUE",
            "gambar": "JAUFIH_ANANTARA_BL_(FILEminimizer).jpg.jpg",
            "mockup": "47DRSM_mock_ANANTARA_Blue.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1906",
            "kode": "ANANTARA GN",
            "real_kode": "ANANTARA",
            "warna": "GREEN",
            "gambar": "QGQZ3D_ANANTARA_GN_(FILEminimizer).jpg.jpg",
            "mockup": "CWRBCN_mock_ANANTARA_Green.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1946",
            "kode": "BRITANIA BN",
            "real_kode": "BRITANIA",
            "warna": "BROWN",
            "gambar": "G4WX4G_WhatsApp_Image_2022-03-22_at_12.33.00_(FILEminimizer).jpeg.jpeg",
            "mockup": "NBY0PD_mock_4040_BRITANIA_BN.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1947",
            "kode": "BRITANIA GY",
            "real_kode": "BRITANIA",
            "warna": "GREY",
            "gambar": "ZA7PQO_WhatsApp_Image_2022-03-22_at_12.34.49_(FILEminimizer).jpeg.jpeg",
            "mockup": "5X32O2_mock_4040_BRITANIA_GY.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1958",
            "kode": "MADRID GY",
            "real_kode": "MADRID",
            "warna": "GREY",
            "gambar": "M1UUJ9_Madrid_gy_(FILEminimizer).png.png",
            "mockup": "B5ZSTT_mock_interior_Unnamed_Space-459_(1).jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1959",
            "kode": "MADRID BL",
            "real_kode": "MADRID",
            "warna": "BLUE",
            "gambar": "LQ2FFC_Madrid_BL_(FILEminimizer).png.png",
            "mockup": "P53OF0_mock_interior_Unnamed_Space-469.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1960",
            "kode": "MADRID GN",
            "real_kode": "MADRID",
            "warna": "GREEN",
            "gambar": "WM7FY7_Madrid_GN_(FILEminimizer).png.png",
            "mockup": "V6JTBM_mock_interior_Unnamed_Space-467_(1).jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "1973",
            "kode": "BLUESKY BL",
            "real_kode": "BLUESKY",
            "warna": "BLUE",
            "gambar": "RSHS52_BLUESKY_BL_(FILEminimizer).png.png",
            "mockup": "ZZXOXI_mock_interior_Unnamed_Space-481.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1974",
            "kode": "BLUESKY BG",
            "real_kode": "BLUESKY",
            "warna": "BEIGE",
            "gambar": "YGFPIF_BLUESKY_BG_(FILEminimizer).png.png",
            "mockup": "RKILGO_mock_interior_Unnamed_Space-480.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1975",
            "kode": "BLUESKY GY",
            "real_kode": "BLUESKY",
            "warna": "GREY",
            "gambar": "8ANVEP_BLUESKY_GY_(FILEminimizer).png.png",
            "mockup": "B6C710_mock_interior_Unnamed_Space-483.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "1976",
            "kode": "BLUESKY GN",
            "real_kode": "BLUESKY",
            "warna": "GREEN",
            "gambar": "ETT83E_BLUESKY_GN_(FILEminimizer).png.png",
            "mockup": "MLARBJ_mock_interior_Unnamed_Space-482.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2010",
            "kode": "SUNWOOD BG",
            "real_kode": "SUNWOOD",
            "warna": "BEIGE",
            "gambar": "HCIOSN_SUNWOOD_BG_(FILEminimizer)-min.png.png",
            "mockup": "JL3TLP_mock_Unnamed_Space-529.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "2011",
            "kode": "SUNWOOD BN",
            "real_kode": "SUNWOOD",
            "warna": "BROWN",
            "gambar": "N2LVVU_SUNWOOD_BN_(FILEminimizer)-min.png.png",
            "mockup": "T9A1DV_mock_Unnamed_Space-528.jpg.jpg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "2017",
            "kode": "RIVERSTONE BN",
            "real_kode": "RIVERSTONE",
            "warna": "BROWN",
            "gambar": "R02M16_Riverstone_BN_(FILEminimizer)-min.png.png",
            "mockup": "DOKRBK_mock_v2_ok_Unnamed_Space-5.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2018",
            "kode": "RIVERSTONE GY",
            "real_kode": "RIVERSTONE",
            "warna": "GREY",
            "gambar": "H8XPXO_Riverstone_GY_(FILEminimizer)-min.png.png",
            "mockup": "7UJTIU_mock_v2_ok_Unnamed_Space-6.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2019",
            "kode": "77717 CM",
            "real_kode": "77717",
            "warna": "CREAM",
            "gambar": "RJ49VB_AR_77717_CM-1_(FILEminimizer).jpg.jpg",
            "mockup": "VFAVXW_mock_4040_AR_77717_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2020",
            "kode": "77717 GY",
            "real_kode": "77717",
            "warna": "GREY",
            "gambar": "U52MJA_AR_77717_GY_(FILEminimizer).jpg.jpg",
            "mockup": "EUFEG3_mock_4040_AR_77717_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2021",
            "kode": "77727 CM",
            "real_kode": "77727",
            "warna": "CREAM",
            "gambar": "QQNFNX_AR_77727_CM_(FILEminimizer).jpg.jpg",
            "mockup": "DX5HKH_mock_4040_AR_77727_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2022",
            "kode": "77727 GY",
            "real_kode": "77727",
            "warna": "GREY",
            "gambar": "FRZ537_AR_77727GY_(FILEminimizer).jpg.jpg",
            "mockup": "0RCGH4_mock_4040_AR_77727_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2023",
            "kode": "77737 CM",
            "real_kode": "77737",
            "warna": "CREAM",
            "gambar": "M8HU04_AR_77737_CM_(FILEminimizer).jpg.jpg",
            "mockup": "N2MK59_mock_4040_AR_77737_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2024",
            "kode": "77737 GY",
            "real_kode": "77737",
            "warna": "GREY",
            "gambar": "3TY1X2_AR_77737_GY_(FILEminimizer).jpg.jpg",
            "mockup": "UKU8SJ_mock_4040_AR_77737_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2025",
            "kode": "77757 CM",
            "real_kode": "77757",
            "warna": "CREAM",
            "gambar": "7VGFV7_AR_77757_CM.jpeg.jpeg",
            "mockup": "9RDF9L_mock_4040_AR_77757_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2026",
            "kode": "77757 GY",
            "real_kode": "77757",
            "warna": "GREY",
            "gambar": "DP24TR_AR_77757_GY.jpeg.jpeg",
            "mockup": "3BLC8G_mock_4040_AR_77757_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2027",
            "kode": "77767 CM",
            "real_kode": "77767",
            "warna": "CREAM",
            "gambar": "R5E8IN_AR_77767_CM.jpeg.jpeg",
            "mockup": "925AIS_mock_4040_AR_77767_CM.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2028",
            "kode": "77767 GY",
            "real_kode": "77767",
            "warna": "GREY",
            "gambar": "32XRT3_AR_77767_GY.jpeg.jpeg",
            "mockup": "A585CT_mock_4040_AR_77767_GY.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2036",
            "kode": "ARTEMIS BG",
            "real_kode": "ARTEMIS",
            "warna": "BEIGE",
            "gambar": "J6J1ZM_ARTEMIS_BG_(FILEminimizer).png.png",
            "mockup": "RMHQCO_mock_The_Beginner_Guide_Design_Terrace-18.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "2037",
            "kode": "ARTEMIS BN",
            "real_kode": "ARTEMIS",
            "warna": "BROWN",
            "gambar": "LUJ3H4_ARTEMIS_BN_(FILEminimizer).png.png",
            "mockup": "CZAZCS_mock_The_Beginner_Guide_Design_Terrace-17.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "36",
            "tipe": "Wood"
        },
        {
            "id_katalog": "2083",
            "kode": "9929 BG",
            "real_kode": "9929",
            "warna": "BEIGE",
            "gambar": "HRNIWL_WhatsApp_Image_2022-08-15_at_15.00.18.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2084",
            "kode": "9919 BG",
            "real_kode": "9919",
            "warna": "BEIGE",
            "gambar": "XNOGKR_WhatsApp_Image_2022-08-15_at_15.02.40.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2156",
            "kode": "9919 BL",
            "real_kode": "9919",
            "warna": "BLUE",
            "gambar": "7H0XV4_9919_BL_(FILEminimizer)-min.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2157",
            "kode": "9919 GN",
            "real_kode": "9919",
            "warna": "GREEN",
            "gambar": "CLCO1P_9919_GN_(FILEminimizer)-min.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2199",
            "kode": "LONDON GY",
            "real_kode": "LONDON",
            "warna": "GREY",
            "gambar": "6ATRMB_LONDON_GY_(FILEminimizer)-min.png.png",
            "mockup": "A6JHN2_mock_MOck_up_london.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2211",
            "kode": "7722 BL",
            "real_kode": "7722",
            "warna": "BLUE",
            "gambar": "2UJWD9_AR_7722_BL_(FILEminimizer).jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2309",
            "kode": "IZMIR BL",
            "real_kode": "IZMIR",
            "warna": "BLUE",
            "gambar": "MZC8UR_IZMIR_BL_.jpeg.jpeg",
            "mockup": "P767ZI_mock_interior_Unnamed_Space-830.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "2310",
            "kode": "IZMIR BN",
            "real_kode": "IZMIR",
            "warna": "BROWN",
            "gambar": "K8C2CF_IZMIR_BN_.jpeg.jpeg",
            "mockup": "LTFB0N_mock_interior_Unnamed_Space-829.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "2324",
            "kode": "PRIMERA BG",
            "real_kode": "PRIMERA",
            "warna": "BEIGE",
            "gambar": "7K7QDY_PRIMERA_BG.png.png",
            "mockup": "K7UOZE_mock_interior_Unnamed_Space-827.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2325",
            "kode": "PRIMERA GY",
            "real_kode": "PRIMERA",
            "warna": "GREY",
            "gambar": "GPSIXH_PRIMERA_GY.png.png",
            "mockup": "YXUL7W_mock_interior_Unnamed_Space-828.jpeg.jpeg",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2331",
            "kode": "PRIMERA GN",
            "real_kode": "PRIMERA",
            "warna": "GREEN",
            "gambar": "XP4G32_PRIMERA_GN.jpg.jpg",
            "mockup": "AN9HE5_mock_Screen_Shot_2023-03-28_at_13.15.46.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2370",
            "kode": "BRIGHTON BN",
            "real_kode": "BRIGHTON",
            "warna": "BROWN",
            "gambar": "SFMEQT_BRIGHTON_BN_.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "2371",
            "kode": "BRIGHTON GY",
            "real_kode": "BRIGHTON",
            "warna": "GREY",
            "gambar": "P9RX7T_BRIGHTON_GY.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "14",
            "tipe": "Fancy"
        },
        {
            "id_katalog": "2373",
            "kode": "SWANSTON BN",
            "real_kode": "SWANSTON",
            "warna": "BROWN",
            "gambar": "8RUVYE_SWANSTON_BN.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2374",
            "kode": "SWANSTON BL",
            "real_kode": "SWANSTON",
            "warna": "BLUE",
            "gambar": "OL1R2Q_SWANSTON_BL_.jpg.jpg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2375",
            "kode": "GLADSTONE BN",
            "real_kode": "GLADSTONE",
            "warna": "BROWN",
            "gambar": "7TH4ZD_GLADSTONE_BN.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2376",
            "kode": "GLADSTONE GY",
            "real_kode": "GLADSTONE",
            "warna": "GREY",
            "gambar": "YZD1PD_GLADSTONE_GY.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2377",
            "kode": "YARRA WT",
            "real_kode": "YARRA",
            "warna": "WHITE",
            "gambar": "J0ZH2B_YARRA_WT.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2378",
            "kode": "PALMERSTON BN",
            "real_kode": "PALMERSTON",
            "warna": "BROWN",
            "gambar": "FPDGYQ_ALMERSTON_BN.png.png",
            "mockup": "LYPD0W_mock_Screen_Shot_2023-03-31_at_15.54.01.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2379",
            "kode": "PALMERSTON GY",
            "real_kode": "PALMERSTON",
            "warna": "GREY",
            "gambar": "CGA3LG_ALMERSTON_GY.png.png",
            "mockup": "GXHMND_mock_Screen_Shot_2023-03-31_at_15.55.47.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2380",
            "kode": "LA_TROBE BN",
            "real_kode": "LA_TROBE",
            "warna": "BROWN",
            "gambar": "DQBTPF_LA_TROBE_BN.png.png",
            "mockup": "JST0TD_mock_Screen_Shot_2023-03-31_at_17.36.09.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2381",
            "kode": "LA_TROBE GY",
            "real_kode": "LA_TROBE",
            "warna": "GREY",
            "gambar": "ZNJFQ4_LA_TROBE_GY.png.png",
            "mockup": "DF6W88_mock_Screen_Shot_2023-03-31_at_17.35.11.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2382",
            "kode": "JARVIS BG",
            "real_kode": "JARVIS",
            "warna": "BEIGE",
            "gambar": "W7QS8V_JARVIS_BG.jpg.jpg",
            "mockup": "MQI02Z_mock_Screen_Shot_2023-03-31_at_16.15.34.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2383",
            "kode": "BRISSIE BN",
            "real_kode": "BRISSIE",
            "warna": "BROWN",
            "gambar": "92CS7D_BRISSIE_BN_.jpg.jpg",
            "mockup": "53NZXN_mock_BRISSIE_M_BN.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2384",
            "kode": "BRISSIE GY",
            "real_kode": "BRISSIE",
            "warna": "GREY",
            "gambar": "QF8MPN_BRISSIE_GY.jpg.jpg",
            "mockup": "JRI9B1_mock_BRISSIE_M_GY.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2385",
            "kode": "LEIDEN GY",
            "real_kode": "LEIDEN",
            "warna": "GREY",
            "gambar": "N7VM6C_LEIDEN_GY.png.png",
            "mockup": "5Z4SO9_mock_Screen_Shot_2023-04-01_at_06.59.15.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2386",
            "kode": "SENECA BG",
            "real_kode": "SENECA",
            "warna": "BEIGE",
            "gambar": "JE3A1Q_SENECA_BG.png.png",
            "mockup": "INHHIV_mock_SENECA_BG.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2387",
            "kode": "SENECA GY",
            "real_kode": "SENECA",
            "warna": "GREY",
            "gambar": "DQ2BK6_SENECA_GY.png.png",
            "mockup": "Z49BE9_mock_SENECA_GY.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2405",
            "kode": "55525 CM",
            "real_kode": "55525",
            "warna": "CREAM",
            "gambar": "HIHS4T_55525_CM.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2406",
            "kode": "55525 GY",
            "real_kode": "55525",
            "warna": "GREY",
            "gambar": "NORIIL_55525_GY.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2407",
            "kode": "55525 GN",
            "real_kode": "55525",
            "warna": "GREEN",
            "gambar": "JYXNXY_55525_GN.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2408",
            "kode": "55525 BL",
            "real_kode": "55525",
            "warna": "BLUE",
            "gambar": "PVWCAU_55525_BL.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2409",
            "kode": "55535 BL",
            "real_kode": "55535",
            "warna": "BLUE",
            "gambar": "2NTY5J_55535_BL.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2410",
            "kode": "55535 CM",
            "real_kode": "55535",
            "warna": "CREAM",
            "gambar": "J99L7X_55535_CM.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2411",
            "kode": "55535 GN",
            "real_kode": "55535",
            "warna": "GREEN",
            "gambar": "K574PV_55535_GN.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2412",
            "kode": "55535 GY",
            "real_kode": "55535",
            "warna": "GREY",
            "gambar": "9RPSR6_55535_GY.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2413",
            "kode": "55515 CM",
            "real_kode": "55515",
            "warna": "CREAM",
            "gambar": "F8OB6L_55515_CM.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2414",
            "kode": "55515 GY",
            "real_kode": "55515",
            "warna": "GREY",
            "gambar": "VQK8LN_55515_GY.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2415",
            "kode": "55515 GN",
            "real_kode": "55515",
            "warna": "GREEN",
            "gambar": "E9U4L7_55515_GN.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2416",
            "kode": "55515 BL",
            "real_kode": "55515",
            "warna": "BLUE",
            "gambar": "CVKCX9_55515_BL.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2417",
            "kode": "ROCKHAMTON GY",
            "real_kode": "ROCKHAMTON",
            "warna": "GREY",
            "gambar": "YTT998_ROCKHAMTON_GY.png.png",
            "mockup": "CL9M6Q_mock_M_ROCKHAMTOM_GY.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2418",
            "kode": "ROCKHAMTON BN",
            "real_kode": "ROCKHAMTON",
            "warna": "BROWN",
            "gambar": "ICFWAZ_ROCKHAMTON_BN.png.png",
            "mockup": "Y9JEPE_mock_MOCK_ROCKHAMTON_BN.png.png",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2432",
            "kode": "BRUNETTI BN",
            "real_kode": "BRUNETTI",
            "warna": "BROWN",
            "gambar": "VHODLA_BRUNETTI_BN_-min.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2433",
            "kode": "BRUNETTI GY",
            "real_kode": "BRUNETTI",
            "warna": "GREY",
            "gambar": "QAG7P5_BRUNETTI_GY_-min.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "35",
            "tipe": "Rustic"
        },
        {
            "id_katalog": "2434",
            "kode": "MENDOZA GY",
            "real_kode": "MENDOZA",
            "warna": "GREY",
            "gambar": "MLGVXC_MENDOZA_GY_-min.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2435",
            "kode": "MENDOZA GN",
            "real_kode": "MENDOZA",
            "warna": "GREEN",
            "gambar": "P7ZJVN_MENDOZA_GN_-min.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2436",
            "kode": "MENDOZA BL",
            "real_kode": "MENDOZA",
            "warna": "BLUE",
            "gambar": "E7CKI1_MENDOZA_BL_-min.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2441",
            "kode": "55565 CM",
            "real_kode": "55565",
            "warna": "CREAM",
            "gambar": "ULL3QL_55565_CM_.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2442",
            "kode": "55565 GY",
            "real_kode": "55565",
            "warna": "GREY",
            "gambar": "GLRF3E_55565_GY_.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2443",
            "kode": "55575 CM",
            "real_kode": "55575",
            "warna": "CREAM",
            "gambar": "KLDWCC_55575_CM_.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2444",
            "kode": "55575 GY",
            "real_kode": "55575",
            "warna": "GREY",
            "gambar": "4PS0XF_55575_GY_.jpeg.jpeg",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2445",
            "kode": "55585 CM",
            "real_kode": "55585",
            "warna": "CREAM",
            "gambar": "OXEKZA_55585_CM.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2446",
            "kode": "55585 GY",
            "real_kode": "55585",
            "warna": "GREY",
            "gambar": "9ALKDL_55585_GY.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2451",
            "kode": "55595 CM",
            "real_kode": "55595",
            "warna": "CREAM",
            "gambar": "KNP0F8_55595_cm_.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2452",
            "kode": "55595 GY",
            "real_kode": "55595",
            "warna": "GREY",
            "gambar": "FVZORJ_55595_gy_.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2453",
            "kode": "88878 CM",
            "real_kode": "88878",
            "warna": "CREAM",
            "gambar": "BNCJ61_88878_cm_.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2454",
            "kode": "88878 GY",
            "real_kode": "88878",
            "warna": "GREY",
            "gambar": "R6BSJW_88878_gy_.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "6",
            "ukuran": "Arwana 40x40",
            "id_tipe": "10",
            "tipe": "Marble"
        },
        {
            "id_katalog": "2472",
            "kode": "SANTIAGO WT",
            "real_kode": "SANTIAGO",
            "warna": "WHITE",
            "gambar": "J902GV_SANTIAGO_WT_.png.png",
            "mockup": "",
            "link": "https://primagrahakeramindo.com/server/upload/katalog/",
            "id_ukuran": "7",
            "ukuran": "Arwana Digital 40x40",
            "id_tipe": "33",
            "tipe": "Marble"
        }
    ];

  var products = "",
      productz = "",
      ukurans = "",
      warnas = "",
      tipes = "";

    for (var i = 0; i < data.length; i++) {
      var ukuran = data[i].ukuran,
          warna = data[i].warna,
          tipe = data[i].tipe,
            // price = data[i].price,
            // rawPrice = price.replace("$",""),
            // rawPrice = parseInt(rawPrice.replace(",","")),
            // 
          kode = data[i].kode,
          image = data[i].link + data[i].gambar ;
      
      //create product cards
      // products += "<div class='col-sm-4 product' data-ukuran='" + ukuran + "' data-warna='" + warna + "' data-tipe='" + tipe + "'><div class='product-inner text-center'><img src='" + image + "'><br />ukuran: " + ukuran + "<br />warna: " + warna + "<br />tipe: " + tipe + "<br />Kode: " + kode + "</div></div>";
      
      // products += `
      //   <div class="item my-2 p-4 border product data-ukuran="${ukuran}" data-warna="${warna}" data-tipe="${tipe}">
      //       <div class="product-inner text-center">
      //       <img src="${image}">
      //           <br />ukuran: ${ukuran}
      //           <br />warna: ${warna}
      //           <br />tipe: " + ${tipe}
      //           <br />Kode: " + ${kode}
      //       </div>
      //   </div>
      // `;
      productz += `
        <div class="w-72 bg-white shadow-xl rounded-xl duration-500 border-1 border-gray-300 hover:scale-105 hover:shadow-2xl">
            <a href="#">
              <img src="${image}" alt="Product" class="h-80 w-72 object-cover rounded-t-xl" />
              <div class="px-4 py-3 w-72">
                <span class="text-gray-400 mr-3 uppercase text-xs">${ukuran}</span>
                <p class="text-lg font-bold text-black truncate block capitalize">${kode}</p>
                <div class="flex items-center">
                  <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded text-amber-600 bg-amber-200 uppercase last:mr-0 mr-1">${tipe}</span>
                  <span class="text-sm font-medium bg-`+warna.toLowerCase()+`-100 py-1 px-2 rounded text-`+warna.toLowerCase()+`-500 align-middle">${warna}</span>
                    <!--<p class="text-lg font-semibold text-black cursor-auto my-3">${tipe}</p>
                  <del><p class="text-sm text-gray-600 cursor-auto ml-2">$199</p>
                  </del>-->
                  <div class="ml-auto"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-bag-plus" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M8 7.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V12a.5.5 0 0 1-1 0v-1.5H6a.5.5 0 0 1 0-1h1.5V8a.5.5 0 0 1 .5-.5z" />
                      <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5z" />
                    </svg></div>
                </div>
              </div>
            </a>
        </div>
      `;

      /*productz += `
        <div class="w-72 bg-white shadow-md rounded-xl duration-500 hover:scale-105 hover:shadow-xl">
            <a href="#">
              <img src="https://images.unsplash.com/photo-1651950519238-15835722f8bb?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwcm9maWxlLXBhZ2V8Mjh8fHxlbnwwfHx8fA%3D%3D&auto=format&fit=crop&w=500&q=60" alt="Product" class="h-80 w-72 object-cover rounded-t-xl" />
              <div class="px-4 py-3 w-72">
                <span class="text-gray-400 mr-3 uppercase text-xs">Brand</span>
                <p class="text-lg font-bold text-black truncate block capitalize">Product Name</p>
                <div class="flex items-center">
                  <p class="text-lg font-semibold text-black cursor-auto my-3">$149</p>
                  <del>
                    <p class="text-sm text-gray-600 cursor-auto ml-2">$199</p>
                  </del>
                  <div class="ml-auto"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-bag-plus" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M8 7.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V12a.5.5 0 0 1-1 0v-1.5H6a.5.5 0 0 1 0-1h1.5V8a.5.5 0 0 1 .5-.5z" />
                      <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5z" />
                    </svg></div>
                </div>
              </div>
            </a>
        </div>
      `;*/


      //create dropdown of ukurans
      if (ukurans.indexOf("<option value='" + ukuran + "'>" + ukuran + "</option>") == -1) {
        ukurans += "<option value='" + ukuran + "'>" + ukuran + "</option>";
      }
      
      //create dropdown of warnas
      if (warnas.indexOf("<option value='" + warna+"'>" + warna + "</option>") == -1) {
        warnas += "<option value='" + warna + "'>" + warna + "</option>";
      }
      
      //create dropdown of tipes
      if (tipes.indexOf("<option value='" + tipe + "'>" + tipe + "</option>") == -1) {
        tipes += "<option value='" + tipe + "'>" + tipe + "</option>";
      }
    }

    jQuery(".wrapper").html(products);
    jQuery("#products").html(productz);

  const wrapper = document.querySelector(".wrapper")
  const pagination = document.querySelector(".pagination")
  const items = Array.from(document.querySelectorAll(".item"))
  let filteredItems = items;
  let currPage = 1;

  filters.addEventListener('submit', e => {
    e.preventDefault()
    console.log(e.target);

    const keyword = document.querySelector("input[name=keyword]").value
    const type = document.querySelector("select[name=type]").value

    if (keyword && type) {
      filteredItems = items.filter(el => {
        return el.classList.contains(type) && el.querySelector("h3").innerText.indexOf(keyword) > -1
      })
    } else if (!keyword && type) {
      filteredItems = items.filter(el => {
        return el.classList.contains(type)
      })
    } else if (keyword && !type) {
      filteredItems = items.filter(el => {
        return el.querySelector("h3").innerText.indexOf(keyword) > -1
      })
    } else {
      filteredItems = items
    }
    currPage = 1;
    if (filteredItems.length !== 0) {
      pagination.style.display = "flex";
      setHTML(filteredItems)
    } else {
      pagination.style.display = "none";
      wrapper.innerHTML = "<p>No Data Found.</p>"
    }
  })

  function paginate(totalItems, currentPage = 1, pageSize = 2, maxPages = 3) {

    let totalPages = Math.ceil(totalItems / pageSize);
    if (currentPage < 1) {
      currentPage = 1;
    } else if (currentPage > totalPages) {
      currentPage = totalPages;
    }

    let startPage, endPage;
    if (totalPages <= maxPages) {
      startPage = 1;
      endPage = totalPages;
    } else {
      let maxPagesBeforeCurrentPage = Math.floor(maxPages / 2);
      let maxPagesAfterCurrentPage = Math.ceil(maxPages / 2) - 1;
      if (currentPage <= maxPagesBeforeCurrentPage) {
        startPage = 1;
        endPage = maxPages;
      } else if (currentPage + maxPagesAfterCurrentPage >= totalPages) {
        startPage = totalPages - maxPages + 1;
        endPage = totalPages;
      } else {
        startPage = currentPage - maxPagesBeforeCurrentPage;
        endPage = currentPage + maxPagesAfterCurrentPage;
      }
    }

    let startIndex = (currentPage - 1) * pageSize;
    let endIndex = Math.min(startIndex + pageSize - 1, totalItems - 1);

    let pages = Array.from(Array((endPage + 1) - startPage).keys()).map(i => startPage + i);

    return {
      totalItems: totalItems,
      currentPage: currentPage,
      pageSize: pageSize,
      totalPages: totalPages,
      startPage: startPage,
      endPage: endPage,
      startIndex: startIndex,
      endIndex: endIndex,
      pages: pages
    };
  }

  function setHTML(items) {
    wrapper.innerHTML = ""
    pagination.innerHTML = ""
    const { totalItems, currentPage, pageSize, totalPages, startPage, endPage, startIndex, endIndex, pages } = paginate(items.length, currPage, 2, 3)

    const nav = document.createElement("nav")
    nav.classList.add(...['relative', 'z-0', 'inline-flex', 'rounded-md', 'shadow-sm', '-space-x-px'])

    let paginationHTML = ""
    paginationHTML += `<button ${currentPage === 1 && 'disabled'} class="${currentPage === 1 ? 'cursor-not-allowed' : 'prev'} relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                  <span class="sr-only">Previous</span>
                  <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                  </svg>
              </button>`

    pages.forEach(page => {
      if (currentPage === page) {
        paginationHTML += `<button class="z-10 bg-indigo-50 border-indigo-500 text-indigo-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium" page="${page}" ${currentPage === page && 'disabled'}>${page}</button>`
      } else {
        paginationHTML += `<button class="page bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium" page="${page}" ${currentPage === page && 'disabled'}>${page}</button>`
      }
    })

    paginationHTML += `<button ${currentPage === endPage && 'disabled'} class="${currentPage === endPage ? 'cursor-not-allowed' : 'next'} relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                  <span class="sr-only">Next</span>
                  <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
              </button>`

    nav.innerHTML = paginationHTML
    pagination.append(nav)

    const start = (currentPage - 1) * pageSize, end = currentPage * pageSize;
    items.slice(start, end).forEach(el => {
      wrapper.append(el)
    })
  }

  document.body.addEventListener("change", function (e) {
    console.log(e.target);
  })
  document.addEventListener('click', function (e) {
    const $this = e.target
    console.log($this);
    if ($this.classList.contains("page")) {
      currPage = parseInt($this.getAttribute("page"))
      setHTML(filteredItems)
    }
    if ($this.classList.contains("next")) {
      currPage += 1;
      setHTML(filteredItems)
    }
    if ($this.classList.contains("prev")) {
      currPage -= 1;
      setHTML(filteredItems)
    }
  });
  setHTML(filteredItems)

  jQuery.ajax({
    url: 'https://unoceramics.com/api/catalog',
    type: 'GET',
    dataType: 'jsonp',
    data: {param1: 'value1'},
    complete: function(xhr, textStatus) {
      //called when complete
      console.log({xhr:xhr, textStatus:textStatus})
    },
    success: function(data, textStatus, xhr) {
      //called when successful
      console.log({data:data,xhr:xhr, textStatus:textStatus})
    },
    error: function(xhr, textStatus, errorThrown) {
      console.log({errorThrown:errorThrown,xhr:xhr, textStatus:textStatus})
      //called when there is an error
    }
  });

</script>