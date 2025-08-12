# PHP test project
### Database: PostgresSQL 16.9
#### Create posts table;

    CREATE TABLE IF NOT EXISTS public.posts(
    id bigint NOT NULL,
    title character varying COLLATE pg_catalog."default" NOT NULL,
    body text COLLATE pg_catalog."default" NOT NULL,
    user_id bigint NOT NULL,
    CONSTRAINT post_pkey PRIMARY KEY (id))

#### Create comments table;

    CREATE TABLE IF NOT EXISTS public.comments(
    id bigint NOT NULL,
    name character varying COLLATE pg_catalog."default" NOT NULL,
    email character varying COLLATE pg_catalog."default" NOT NULL,
    body text COLLATE pg_catalog."default" NOT NULL,
    post_id bigint NOT NULL,
    CONSTRAINT comment_pkey PRIMARY KEY (id),
    CONSTRAINT post_comment_fk FOREIGN KEY (post_id)
        REFERENCES public.posts (id) MATCH SIMPLE
        ON UPDATE NO ACTION
        ON DELETE CASCADE
        NOT VALID)

### To import data use the import.php script


