# Installation

## Configuration

Create `src/config.yml` file:

```yaml
---
postgresql:
  host: "db"
  port: 5432
  dbname: "drawing-tool"
  user: "drawing-tool"
  password: "drawing-tool"

formats:
  - code: "GML"
    srs:
      - "EPSG:4326"
      - "EPSG:31370"
  - code: "KML"
  - code: "MapInfo File"
    srs:
      - "EPSG:4326"
      - "EPSG:31370"
  - code: "ESRI Shapefile"
    srs:
      - "EPSG:4326"
      - "EPSG:31370"
```

## Run locally

```bash
docker compose up --build
```

This will build the application using `Dockerfile` and run the required PostgreSQL database. It will mount the `src/config.yml` to get the configuration.

Open <https://localhost:8443/> to see the application.

**Note:** This runs Caddy with a self-signed SSL certificate.
