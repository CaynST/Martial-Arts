# Modelo entidad-relación

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string rol "admin | espectador"
        string password
    }
    PELEADORES {
        bigint id PK
        string nombre
        string alias
        string universo
        string raza
        smallint edad
        string categoria
        string nivel "basico | intermedio | avanzado | maestro"
        string estado "activo | inactivo"
    }
    DUELOS {
        bigint id PK
        bigint peleador_1_id FK
        bigint peleador_2_id FK
        date fecha
        time hora
        string arena
        string ronda
        string estado "programado | en_curso | finalizado | cancelado"
    }
    RESULTADOS {
        bigint id PK
        bigint duelo_id FK,UK
        bigint ganador_id FK
        string tipo_victoria "rendicion | nocaut | decision"
        smallint duracion_minutos
        text observaciones
    }

    PELEADORES ||--o{ DUELOS : "peleador 1"
    PELEADORES ||--o{ DUELOS : "peleador 2"
    DUELOS ||--o| RESULTADOS : "tiene"
    PELEADORES ||--o{ RESULTADOS : "gana"
```

## Relaciones

- **USERS** no participa del torneo: sólo autentica y autoriza. El campo `rol` distingue administración de espectador.
- **PELEADORES → DUELOS** dos veces: `peleador_1_id` y `peleador_2_id`. La validación impide que sean la misma persona.
- **DUELOS → RESULTADOS** uno a uno: `resultados.duelo_id` es único.
- **PELEADORES → RESULTADOS** por `ganador_id`; la validación exige que coincida con uno de los dos contendientes del duelo.
- Borrar un duelo arrastra su resultado (`cascadeOnDelete`). Borrar un peleador con historia está restringido (`restrictOnDelete`); la aplicación lo da de baja en lugar de eliminarlo.
