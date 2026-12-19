# Drawing tool

Easy tool to draw and export the result in several formats using `ogr2ogr`.

## PostgreSQL

*PostgreSQL* is used to validate the geometry. You'll need to specify the configuration to connect to the database with `PostGIS` extension enabled.

## Export formats

The application allows you to export the geometry in several formats. Those formats are the format produced by `ogr2ogr`. You can find the list here : <http://www.gdal.org/ogr_formats.html>.

To add a format in the resulting ZIP file, you just have to add it (according to the code defined by "OGR Vector Formats") in the configuration file.

If you want to export the geometry with several Spatial Reference Systems (SRS), you just have to specify it in the configuration file (as long as the format allows it, `KML` is always in `EPSG:4326`). You can find more information about SRS here : <https://epsg.io/>.

## Install

See [`INSTALL.md`](./INSTALL.md).
