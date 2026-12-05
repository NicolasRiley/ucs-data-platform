# Background

Most client-side applications need a **directory** to store files. Normally, it does not matter where this directory is; however, the **Leaflet plugin** needs to be run from a _web server_ due to a security issue in the HTTP protocol.

So! Let's create a directory in the **public root** of your webserver using the XAMPP stack.

**XAMPP stack** is just a combination of software packages that all work together, and you can install them all at one time with a single download which includes the Apache web server, MySQL database, a PHP interpreter, and a Perl interperter. <mark style="background-color: yellow;">This package creates a local web server on your own computer that you can use to test your code before uploading it to a real web server.</mark> XAMPP stack also uses the same software that's available on most web hosting sites, so it's generally a trivial process to upload your website to a hosting service. Furthermore, XAMPP makes it easy to add Content Management Software (CMS) like WordPress. 
* **X** = cross platform; the XAMPP package is available for Windows, Mac, and Linux computers
* **A** = Apache Web Server; an open-source server software that knows how to receive a request from a client, process it, and return a response
* **M** = MariaDB database (an open-source fork of MySQL before Oracle purchased it)
* **P** = PHP programming language; a server-side programming language 
* **P** = PERL programming language; another server-side programming language

## Installing XAMPP

1. [Download XAMPP here](https://www.apachefriends.org/download.html)

    <img src=".attachments/xampp-download.png" width="40%" height="40%" alt="Downloading XAMPP">

1. Drop the desired website folder inside the `htdocs` folder of the XAMPP folder (example: `caltierra`) (macOS: `Applications/XAMPP/xampfiles/htdocs`)

    <img src=".attachments/xampp-folder.png" width="40%" height="40%" alt="XAMPP folder">

1. Open the XAMPP control panel and start the **Apache** module; it will turn *green* when it's running (macOS: `Applications/XAMPP/xampfiles/manager-osx`)

    <img src=".attachments/xampp-control-panel.png" width="40%" height="40%" alt="XAMPP control panel">

1. Ensure that your desired website folder lives inside the `htdocs` folder of `xampp` (macOS: `Applications/XAMPP/xamppfiles/htdocs`)

1. Go to your browser and type `http://localhost/<desired-path>`

    * Example: [http://localhost/caltierra](http://localhost/caltierra) (Note: Not specifying a file will default to the `index.html` file.)

## Local databases

Note: You can access a database many different ways through many different clients. For example:
* **Standalone GUI**: `pgAdmin` - good option for managing a database locally during development
* **Webpage GUI**: `phpPgAdmin` - good option for managing a database once it's loaded to a remote server
* **QGIS** - a good option for loading and managing geospatial data

### Table of Contents

- [Setup](#setup-back)
  - [Client: phpPgAdmin (browser)](#client-phppgadmin-browser-back)
  - [Client: pgAdmin (standalone GUI)](#client-pgadmin-standalone-gui-back)
  - [Summary](#summary-back)
- [Creating a new PostGIS database](#creating-a-new-postgis-database-back)
  - [Client: pgAdmin (standalone GUI)](#client-pgadmin-standalone-gui-back-1)
  - [Client: phpPgAdmin (browser)](#client-phppgadmin-browser-back-1)
  - [Summary](#summary-back-1)
- [Loading data from GeoJSON files to the newly created PostGIS database and SQL querying](#loading-data-to-a-postgis-database-back)
  - [Client: QGIS](#client-qgis-back)
  - [Summary](#summary-back-2)
- [Adding a new category field to a table](#adding-a-new-category-field-to-a-database-table-back)
  - [Client: QGIS](#client-qgis-back-1)
  - [Summary](#summary-back-3)

<hr>

### Setup [(back)](#table-of-contents)

1. If you haven't already, download [XAMPP](https://www.apachefriends.org/download.html)

1. If you haven't already, download [QGIS](https://qgis.org/download/)

#### Client: phpPgAdmin (browser) [(back)](#table-of-contents)

1. Follow [this YouTube video](https://youtu.be/DFvBnsY15Bo) for installing PostgreSQL in XAMPP and integrating phpPgAdmin; alternatively, I've also outlined the steps below!
1. Download [PostgreSQL](https://www.postgresql.org/download/)
1. Create a `pgsql` folder inside `xampp` (macOS: `Applications/XAMPP/xamppfiles`)

    <img src=".attachments/pgsql-folder.png" width="40%" height="40%" alt="pgsql folder inside XAMPP"> 

1. Create a `#` folder inside `pgsql` where `#` is the version number. (In my case, it was version 18.)

    <img src=".attachments/pgsql-version-number.png" width="40%" height="40%" alt="pgsql version number folder inside XAMPP">

1. Run the PostgreSQL installer and **select the pgsql version folder you created in the previous step as the "Installation Directory."** (In my case, it was version 18.)

    <img src=".attachments/pgsql-installation-directory.png" width="40%" height="40%" alt="PostgreSQL installation directory"> 

1. Keep all components selected

    <img src=".attachments/pgsql-components.png" width="40%" height="40%" alt="PostgreSQL components"> 

1. Keep the default created data directory path

    <img src=".attachments/pgsql-data-directory-path.png" width="40%" height="40%" alt="PostgreSQL data directory path"> 

1. Create a password for the database superuser
    
    <img src=".attachments/pgsql-superuser-password.png" width="40%" height="40%" alt="PostgreSQL superuser password creation">

    * Note: The username for the database superuser is `postgres`. The password is what you create

1. Keep the port number as `5432`, which is the default TCP port associated with PostgreSQL connections

    <img src=".attachments/pgsql-port.png" width="40%" height="40%" alt="PostgreSQL port">

1. **RECOMMENDATION**: _Deselect_ the option to Launch Stack Builder at exit. (Stack Builder at this stage led me into an infinite loop of installations...)

    <img src=".attachments/stackbuilder-deselect.png" width="40%" height="40%" alt="Deselect Stack Builder at exit">

1. Next, open `xampp` > `php` > `php` **Configuration settings** file (macOS: `Applications/XAMPP/xamppfiles/etc/php.ini`):

    <img src=".attachments/xampp-php-config-settings.png" width="40%" height="40%" alt="XAMPP PHP configuration settings">

1. Uncomment the `pdo_pgsql` and `pgsql` extensions and save

    <img src=".attachments/php-extensions.png" width="40%" height="40%" alt="PHP extensions">

1. Download [phppgadmin](https://github.com/phppgadmin/phppgadmin) from GitHub by clicking the green <mark style="background-color: green;">**Code**</mark> button and **Download ZIP**

    <img src=".attachments/phppgadmin-download.png" width="40%" height="40%" alt="phppgadmin download">

1. Extract the `phppgadmin-master` folder from the ZIP file

1. Create a `phppgadmin` folder in the `xampp` folder

    <img src=".attachments/phppgadmin-folder.png" width="40%" height="40%" alt="phppgadmin folder">

1. Copy the contents of the `phppgadmin-master` folder into `phppgadmin`:

    <img src=".attachments/phppgadmin-contents.png" width="40%" height="40%" alt="phppgadmin contents">

1. Navigate to `xampp` > `phppgadmin` > `conf` and change the `PHP-DIST File` extension to `php` by renaming the file to delete `-dist`:

    <img src=".attachments/php-config-file-extension.png" width="40%" height="40%" alt="phppgadmin config file extension">

1. Open the `xampp` > `phppgadmin` > `conf` > `config.inc.php` file (note the `.php` extension now) and edit the following lines:

    ```php
    // Hostname or IP address for server.  Use '' for UNIX domain socket.
    // use 'localhost' for TCP/IP connection on this computer
    $conf['servers'][0]['host'] = 'localhost';
    ```

    ```php
    // Specify the path to the database dump utilities for this server.
    // You can set these to '' if no dumper is available.
    $conf['servers'][0]['pg_dump_path'] = 'c:\\xampp\\pgsql\\#\\bin\\pg_dump.exe';
    $conf['servers'][0]['pg_dumpall_path'] = 'c:\\xampp\\pgsql\\#\\bin\\pg_dumpall.exe';
        // Note: Replace # with the version number that you named your PostgreSQL folder
		// macOS paths:
    	// /Applications/XAMPP/xamppfiles/pgsql/#/bin/pg_dump.exe
    	// /Applications/XAMPP/xamppfiles/pgsql/#/bin/pg_dumpall.exe
    ```

    ```php
    // If extra login security is true, then logins via phpPgAdmin with no
    // password or certain usernames (pgsql, postgres, root, administrator)
    // will be denied. Only set this false once you have read the FAQ and
    // understand how to change PostgreSQL's pg_hba.conf to enable
    // passworded local connections.
    $conf['extra_login_security'] = false;
    ```

1. Open the `xampp` > `apache` > `conf` > `extra` > `httpd-xampp.conf` file and add the following lines. The top half should be existing code, and the bottom part will be what to add:

    <img src=".attachments/xampp-apache.png" width="40%" height="40%" alt="xampp apache folder">

    ```conf
    # Existing code
    <Directory "C:/xampp/htdocs/xampp">
        <IfModule php_module>
    	    <Files "status.php">
    		    php_admin_flag safe_mode off
    	    </Files>
        </IfModule>
        AllowOverride AuthConfig
    </Directory>

    # Code to add right below the existing code!
    Alias /phppgadmin "c:/xampp/phppgadmin"
    <directory "c:/xampp/phppgadmin">
        AllowOverride AuthConfig
        Require all granted
    </directory>
    ```
    <img src=".attachments/xampp-httpd-add.png" width="40%" height="40%" alt="Modifying httpd">

1. Open the XAMPP control panel and start the **Apache** module; it will turn *green* when it's running

    <img src=".attachments/xampp-control-panel.png" width="40%" height="40%" alt="XAMPP control panel">

1. Navigate to your browser and type [http://localhost/phppgadmin](http://localhost/phppgadmin). You should see a screen that looks like:

    <img src=".attachments/phppgadmin-browser.png" width="40%" height="40%" alt="phpPgAdmin in browser">

1. Click on `PostgreSQL` server on the left navigation bar and try to login

  * **Username**: postgres
  * **Password**: Whatever you created

If you get a **"Virtual Class -- cannot instantiate"** error, read on. (Note: I might've relied on AI overview for this, so take the accuracy of this information with a grain of salt...). This error is supposedly caused by PHP 8 depracating the old constructor syntax, which triggers an old `die()` statement in the obsolete ADOdb library. To fix this, you must modify two files in your phpPgAdmin installation:

1. **Comment out the virtual class constructor**: Locate the file `xampp/phppgadmin/libraries/adodb/adodb.inc.php` and comment out the constructor that throws the error:

    ```php
    /**
	 * Constructor
	 */
	// function __construct()			
	// {
	// 	die('Virtual Class -- cannot instantiate');
	// }
    ```

    <img src=".attachments/obsolete-constructor.png" width="40%" height="40%" alt="Comment out constructor">

1. **Replace the obsolete `each()` function**: Locate the file `xampp/phppgadmin/all_db.php`. Find the line that uses the depracated `each()` function and replace it with a `foreach` loop:

    ```php
    <!-- Original -->
    while (list ($key) = each ($data->codemap)) { 
        ... }

    <!-- Replacement -->
    foreach ($data->codemap as $key => $value) {
        ... }
    ```

    <img src=".attachments/foreach-replacement.png" width="40%" height="40%" alt="replacing each() with foreach()">

1. **Address the version mismatch**: Open `xampp/phppgadmin/classes/database/Connection.php` and add an extra default case as follows. This tells phpPgAdmin to fall back to the generic `Postgres` driver for any unrecognized version:

    ```php
    <!-- Original -->
    // Detect version and choose appropriate database driver
    switch (substr($version,0,2)) {
        case '14': return 'Postgres';break;
        case '13': return 'Postgres13';break;
        case '12': return 'Postgres12';break;
        case '11': return 'Postgres11';break;
        case '10': return 'Postgres10';break;
    }

    <!-- Addition -->
    // Detect version and choose appropriate database driver
    switch (substr($version,0,2)) {
        ...
        case '10': return 'Postgres10';break;
        default: return 'Postgres';break;
    }
    ```

    <img src=".attachments/driver-default-case.png" width="40%" height="40%" alt="Postgres driver default case">

1. Reload [http://localhost/phppgadmin](http://localhost/phppgadmin) and try to login again!

#### Client: pgAdmin (standalone GUI) [(back)](#table-of-contents)

1. As a part of your [PostgreSQL](https://www.postgresql.org/download/) download, you should actually already have `pgAdmin 4`! The application should be located in `xampp/pgsql/#/pgAdmin 4/runtime/pgAdmin4.exe` where `#` is the folder of the version number that you created earlier

    <img src=".attachments/pga4-exe.png" width="40%" height="40%" alt="pgAdmin 4 executable">

#### Summary [(back)](#table-of-contents)

The two methods outlined above, `phpPgAdmin` (browser) and `pgAdmin 4` (standalone GUI), demonstrate how you can **access** the _same database_ through _different clients!_ The next section will walk you through how to _create_ a new database

<hr>

### Creating a New PostGIS Database [(back)](#table-of-contents)

#### Client: pgAdmin (standalone GUI) [(back)](#table-of-contents)

1. Open `pgAdmin 4` located in `xampp/pgsql/#/pgAdmin 4/runtime/pgAdmin4.exe` where `#` is the folder of the version number that you created earlier

    <img src=".attachments/pga4-dashboard.png" width="40%" height="40%" alt="pgAdmin dashboard">

1. On the left navigation bar, expand the `Servers` dropdown and right click on `PostgreSQL` > `Databases` > `Create` > `Database...` to create a database

    <img src=".attachments/pga4-create-database.png" width="40%" height="40%" alt="Create database through pgAdmin 4">

1. Provide a name for the database. (In this example, the name is **ucs**)

1. Select an owner for the database from the dropdown. The choices show the list of users that have been assigned roles in the database; you should be able to see `postgres`:

    <img src=".attachments/pga4-create-database-example.png" width="40%" height="40%" alt="Create database example">

In your newly created database, notice how `Schemas` > `public` > `Functions` has no functions. This means that PostGIS hasn't been enabled in the newly created database yet, since you would otherwise see all the PostGIS functions available. To get PostGIS functions, we need to install the `PostGIS` bundle:

1. Run the Stack Builder app in `xampp/pgsql/#/bin` where `#` is the folder of the version number that you created earlier

    <img src=".attachments/stackbuilder-app.png" width="40%" height="40%" alt="Stackbuilder app">

1. Select the **_local_** `PostgreSQL 18` that you want to install packages in:

    <img src=".attachments/stackbuilder-installation.png" width="40%" height="40%" alt="Stackbuilder installation">

1. Select `Spatial Extensions` > One of the PostGIS bundles. (In my case, I chose **PostGIS 3.7 Bundle for PostgreSQL 18 (64 bit) v3.7.0**)

    <img src=".attachments/stackbuilder-postgis-bundle.png" width="40%" height="40%" alt="PostGIS bundle selection">

1. Select your download directory as `xampp/pgsql/18` and follow installation prompts

    <img src=".attachments/stackbuilder-postgis-download-directory.png" width="40%" height="40%" alt="PostGIS bundle download directory">

1. Reopen `pgAdmin 4` from `xampp/pgsql/#/pgAdmin 4/runtime/pgAdmin4.exe` where `#` is the folder of the version number that you created earlier

1. Right click on your database > `Extensions` > `Create` > `Extension...`

    <img src=".attachments/pga4-database-add-extension.png" width="40%" height="40%" alt="Add database extensions">

1. Expand the dropdown and select `postgis`

    <img src=".attachments/pga4-postgis-extension.png" width="40%" height="40%" alt="postgis extension">

Now, you should be able to see all the PostGIS extensions in your database > `Schemas` > `public` > `Functions`!!

<img src=".attachments/pga4-postgis-functions.png" width="40%" height="40%" alt="PostGIS functions">

In fact, reloading [http://localhost/phppgadmin](http://localhost/phppgadmin) from the browser client should show you the `ucs` database (or whatever you named your database) that you created via the `pgAdmin 4` client!

<img src=".attachments/phppgadmin-reload-for-database.png" width="40%" height="40%" alt="PostGIS functions">

#### Client: phpPgAdmin (browser) [(back)](#table-of-contents)

1. Navigate to [http://localhost/phppgadmin](http://localhost/phppgadmin) from the browser client and click `PostgreSQL` server on the left navigation bar and try to login

    <img src=".attachments/phppgadmin-browser.png" width="40%" height="40%" alt="phpPgAdmin in browser">

    * **Username**: postgres
    * **Password**: The password you created earlier

1. Once logged in to the `PostgreSQL` server, click `Create database` at the bottom

    <img src=".attachments/phppgadmin-create-database.png" width="40%" height="40%" alt="phpPgAdmin create database button">

1. Provide a **name** (and, ideally, **encoding** based on the data you want to work with) for your database (in my example, it was `ucs2` with encoding of `UTF8`) and click **create**

    <img src=".attachments/phppgadmin-create-database-form.png" width="40%" height="40%" alt="phpPgAdmin create database form">

1. Again, notice that this newly created database > `Schemas` > `public` > `Functions` has no functions yet!
    
    <img src=".attachments/phppgadmin-no-functions.png" width="40%" height="40%" alt="phpPgAdmin no PostGIS functions">

1. We need to add PostGIS functions, and **we will do this via a SQL command**. First, click on the target database on the left navigation bar. Then, click on the `SQL` tab. You should see a textbox to enter SQL commands that will be sent to the database:

    <img src=".attachments/phppgadmin-sql-tab.png" width="40%" height="40%" alt="phpPgAdmin SQL tab">

1. Enter the following SQL command, and **uncheck** _Paginate results_

    ```sql
    CREATE EXTENSION postgis;
    ```

    <img src=".attachments/phppgadmin-postgis-sql.png" width="40%" height="40%" alt="phpPgAdmin SQL command to get PostGIS">

If you get a depractation warning like:

> **Deprecated:** Function pg_cmdtuples() is deprecated in **C:\xampp\phppgadmin\libraries\adodb\drivers\adodb-postgres64.inc.php** on line **169**

Follow these next steps (again, grabbed from AI overview, so please take with a grain of salt...) Note that this depracation doesn't imply that anything was wrong with the _import_ of PostGIS files; it was simply informing us (the user) that there is a depracated function being used!

1. Open the file `C:\xampp\phppgadmin\libraries\adodb\drivers\adodb-postgres64.inc.php`

1. Locate the line containing the depracated `pg_cmdtuples()` and replace with `pg_affected_rows()`:

    ```php
    // Old
    return pg_cmdtuples($this->_resultid);

    // Replacement
    return pg_affected_rows($this->_resultid);
    ```

Regardless, you should now see your database populated with PostGIS functions:

<img src=".attachments/phppgadmin-sql-postgis-functions.png" width="40%" height="40%" alt="phpPgAdmin result of SQL command to get PostGIS"><br>

To delete this unneeded `ucs2` database, click on the server it belongs to (in my case, the server is `PostgreSQL`) and select the target database to delete. Then, select `Drop` and confirm!

<img src=".attachments/phppgadmin-delete-database.png" width="40%" height="40%" alt="phpPgAdmin delete database">

#### Summary [(back)](#table-of-contents)

The above steps outlined how to create a new database through both a local `pgAdmin 4` client and a browser `phpPgAdmin` client; in theory, however, you can create databases from _any_ client that can connect to the database with proper permissions! Furthermore, I hope the different client views of the same database underscores how, once again, there are various ways to connect to the _same_ database!

### Loading Data to a PostGIS Database [(back)](#table-of-contents)

Try walking through this example with one of our target layers!

#### Client: QGIS [(back)](#table-of-contents)

1. Click on the `Layer` > `Add Layer` > `Add Vector Layer` on the top navigation bar

    <img src=".attachments/qgis-add-vector-layer.png" width="40%" height="40%" alt="Adding vector layers in QGIS">

1. Click on the `...` in **Source** and select the path to your target file. Then, click **Add**. At this point, you should see points corresponding to data from that file!

    <img src=".attachments/qgis-file-path.png" width="40%" height="40%" alt="QGIS file path"><br>
    <img src=".attachments/qgis-layer-display.png" width="40%" height="40%" alt="QGIS attractions example points">

1. Now, we want to **create a connection** to our target database. (In this example, I will be creating a connection to the `ucs` database.) First, in the **Browser** panel on the left, right click on `PostgreSQL` and select **New Connection**:

    <img src=".attachments/qgis-database-connection.png" width="40%" height="40%" alt="QGIS database connection">

1. Create a **name** for your connection. (In this example, I named this connection `ucs`.) These names will simply show up on the table of contents in QGIS.

1. Specify a **host**. In this example, the host will be **localhost**, but it can be a URL, computer name, or IP address

1. Keep the port number as `5432`, which is the default TCP port associated with PostgreSQL connections

1. Specify the **database** name. (In this example, the database we want to connect to is called `ucs`.)

    <img src=".attachments/qgis-connection-details.png" width="40%" height="40%" alt="QGIS database connection details">

1. Inside the **Authentication** panel, click the green <mark style="background-color: green;">**+**</mark> button to create a new authentication configuration

    <img src=".attachments/qgis-connection-authentication.png" width="40%" height="40%" alt="QGIS creating authentication configuration">

1. Name your authentication configuration and provide your login credentials. (In this example, I named the configuration **ucs**)

    <img src=".attachments/qgis-connection-authentication-details.png" width="40%" height="40%" alt="QGIS authentication configuration details">

    * **Username**: postgres
    * **Password**: Whatever you created

1. Click **Test Connection**. Ideally, the connection should be successful!

    <img src=".attachments/qgis-successful-connection.png" width="40%" height="40%" alt="QGIS connection test">

1. Now, on the top navigation bar, click `Database` > `DB Manager...`

    <img src=".attachments/qgis-database-manager.png" width="40%" height="40%" alt="QGIS database manager">

1. In **DB Manager**, on the left navigation bar, expand `PostgreSQL` > `ucs` (or your target database name) > `public` and click on `public`. Then, on the top tool bar, click **Import Layer/File**

    <img src=".attachments/qgis-database-manager-details.png" width="40%" height="40%" alt="QGIS database manager details">

1. In the **Import Vector Layer** panel, select the following:

    <img src=".attachments/qgis-import-vector-layer.png" width="40%" height="40%" alt="Import vector layer panel details">

      * **Input**: The dropdown will include all layers in **Layers**; since we _only_ have one layer in this example, that will be our input
      * **Table** Name of the table; in this example, we will name the table `i15_crop_mapping_2024_provisional`
      * **Options**: It might be helpful to select the following options
        * _Primary key_: id
        * _Geometry column_: geom
        * _Source SRID_: EPSG4326 - WGS 84 -- This is the source Spatial Reference ID that defines coordinates using latitude and longitude 
        * _Target SRID_: EPSG4326 - WGS 84 -- This is the target Spatial Reference ID that defines coordinates using latitude and longitude 
        * _Encoding_: UTF-8
        * Create spatial index

1. Ideally, you should see that the import was successful! Now, if you expand the left navigation bar via `PostgreSQL` > `ucs` > `public`, you should see `i15_crop_mapping_2024_provisional`!

1. If you go to `pgAdmin`, you should _also_ be able to see the `i15_crop_mapping_2024_provisional` table under `PostgreSQL` > `databases` > `ucs` > `Schemas` > `public` > `Tables`

    <img src=".attachments/pga4-qgis-sync.png" width="40%" height="40%" alt="pgAdmin reflects QGIS changes">

1. In `pgAdmin` (standalone application), you can write SQL statements on the `i15_crop_mapping_2024_provisional` table by clicking on the **Query Tool** button on the left navigation bar. Then, try out the SQL statement:

    ```sql
    SELECT * FROM i15_crop_mapping_2024_provisional LIMIT 50;
    ```

1. Execute the script by clicking on **Execute Script** button (that looks like a play button). You should be able to see the `i15_crop_mapping_2024_provisional` data in a table!

    <img src=".attachments/pga4-sql.png" width="40%" height="40%" alt="pgAdmin SQL">

1. In `phpPgAdmin` (browser), you can _also_ write SQL statements on the `i15_crop_mapping_2024_provisional` table! First, click on the target database on the left navigation bar. (In our example, it will be `ucs`.)

1. Enter the following SQL statement and click **Execute**. (Note: There's no need to uncheck "Paginate results" this time!)

    ```sql
    SELECT * FROM i15_crop_mapping_2024_provisional LIMIT 50;
    ```

    <img src=".attachments/phppgadmin-sql.png" width="40%" height="40%" alt="phpPgAdmin SQL"><br>
    <img src=".attachments/phppgadmin-sql-results.png" width="40%" height="40%" alt="phpPgAdmin SQL results">

1. You can *also* run SQL statements on the `i15_crop_mapping_2024_provisional` through QGIS! First, on the top navigation bar, click `Database` > `DB Manager...`

    <img src=".attachments/qgis-database-manager.png" width="40%" height="40%" alt="QGIS database manager">


1. Then, navigate to `PostgreSQL` > `ucs` and click on it to connect. Then click the **SQL Window** button on the top navigation bar:

    <img src=".attachments/qgis-sql-button.png" width="40%" height="40%" alt="QGIS SQL button">

1. Write the following SQL query and execute:

    ```sql
    SELECT * FROM i15_crop_mapping_2024_provisional LIMIT 50;
    ```

    <img src=".attachments/qgis-sql-results.png" width="40%" height="40%" alt="QGIS SQL results">

#### Summary [(back)](#table-of-contents)

Although the above section only walked through loading data to the database via QGIS, it showed how you can querying the new data in all three clients. Regardless, it doesn't matter which client you work in; whatever you do to the database in one client will be visible to all other clients that can connect to the same database. 

In our case, it just so happens that all of our clients run on the same computer (since we used localhost). However, if the database was hosted on a web server, then you can access it from multiple computers and multiple clients, and all the changes that someone makes will be visible to everyone else -- which is the whole point of the client-server architecture! All you need is 1) a client 2) an internet connection and 3) the proper credentials, and you can view and manage your data from any computer, even a tablet or a phone. 

### Adding a new category field to a database table [(back)](#table-of-contents)

#### Client: QGIS [(back)](#table-of-contents)

1. In the **Layer** panel, right click on the `i15_crop_mapping_2024_provisional` and click **"Open Attribute Table"**

    <img src=".attachments/qgis-data-attribute-table-example.png" width="40%" height="40%" alt="QGIS open data attribute table">

1. Click on the **pencil** on the top toolbar to toggle **editing mode**

    <img src=".attachments/qgis-editing-mode.png" width="40%" height="40%" alt="QGIS open data table editing mode">

1. Click on the **New Field** button on the top toolbar

    <img src=".attachments/qgis-new-field-button.png" width="40%" height="40%" alt="QGIS new field button">

    * Note: This method allows you to *manually* add new fields to a database table using QGIS

1. If you go to the other clients, i.e. `pgAdmin` (standalone application) or `phpPgAdmin` (browser), refresh, and run relevant SQL queries, then you should see the new category column you added via QGIS!

#### Summary [(back)](#table-of-contents)

Although the above section only walked through adding a new field to an existing database table via QGIS, you *can* add a field using *any* of the clients shown in this writeup. In fact, you can even write a SQL statement that will add a field.
