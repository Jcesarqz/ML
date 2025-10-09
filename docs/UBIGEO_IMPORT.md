Ubigeo (Perú) — Formato de importación

Coloca un CSV con las columnas (cabecera obligatoria):

department_code,department_name,province_code,province_name,district_code,district_name

Ejemplo (incluido en docs/ubigeo_format.csv):

12,Junín,1201,Huancayo,120101,Huancayo

Cómo importar

1) Copia tu CSV a alguna ruta (p. ej. storage/app/ubigeo.csv)
2) Ejecuta:

php artisan ubigeo:import storage/app/ubigeo.csv --truncate

Notas
- --truncate limpia las tablas antes de importar.
- El comando crea/valida departamentos, provincias y distritos.
- Los selects de Clientes (Departamento/Provincia/Distrito) se llenan desde estas tablas.

