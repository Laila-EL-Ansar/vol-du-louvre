--
-- PostgreSQL database dump
--

-- Dumped from database version 17.5 (Debian 17.5-1.pgdg110+1)
-- Dumped by pg_dump version 17.5 (Debian 17.5-1.pgdg110+1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: tiger; Type: SCHEMA; Schema: -; Owner: postgres
--

CREATE SCHEMA tiger;


ALTER SCHEMA tiger OWNER TO postgres;

--
-- Name: tiger_data; Type: SCHEMA; Schema: -; Owner: postgres
--

CREATE SCHEMA tiger_data;


ALTER SCHEMA tiger_data OWNER TO postgres;

--
-- Name: topology; Type: SCHEMA; Schema: -; Owner: postgres
--

CREATE SCHEMA topology;


ALTER SCHEMA topology OWNER TO postgres;

--
-- Name: SCHEMA topology; Type: COMMENT; Schema: -; Owner: postgres
--

COMMENT ON SCHEMA topology IS 'PostGIS Topology schema';


--
-- Name: fuzzystrmatch; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS fuzzystrmatch WITH SCHEMA public;


--
-- Name: EXTENSION fuzzystrmatch; Type: COMMENT; Schema: -; Owner: 
--

COMMENT ON EXTENSION fuzzystrmatch IS 'determine similarities and distance between strings';


--
-- Name: postgis; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS postgis WITH SCHEMA public;


--
-- Name: EXTENSION postgis; Type: COMMENT; Schema: -; Owner: 
--

COMMENT ON EXTENSION postgis IS 'PostGIS geometry and geography spatial types and functions';


--
-- Name: postgis_tiger_geocoder; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS postgis_tiger_geocoder WITH SCHEMA tiger;


--
-- Name: EXTENSION postgis_tiger_geocoder; Type: COMMENT; Schema: -; Owner: 
--

COMMENT ON EXTENSION postgis_tiger_geocoder IS 'PostGIS tiger geocoder and reverse geocoder';


--
-- Name: postgis_topology; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS postgis_topology WITH SCHEMA topology;


--
-- Name: EXTENSION postgis_topology; Type: COMMENT; Schema: -; Owner: 
--

COMMENT ON EXTENSION postgis_topology IS 'PostGIS topology spatial types and functions';


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: objets; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.objets (
    id integer NOT NULL,
    nom text NOT NULL,
    description text,
    geom public.geometry(Point,4326) NOT NULL,
    type text NOT NULL,
    zoom_min integer NOT NULL,
    icone text,
    code text,
    objet_requis integer,
    visible_depart boolean DEFAULT false,
    objet_libere integer,
    indice text
);


ALTER TABLE public.objets OWNER TO postgres;

--
-- Name: objets_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.objets_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.objets_id_seq OWNER TO postgres;

--
-- Name: objets_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.objets_id_seq OWNED BY public.objets.id;


--
-- Name: points; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.points (
    id integer NOT NULL,
    name text,
    geom public.geometry(Point,4326)
);


ALTER TABLE public.points OWNER TO postgres;

--
-- Name: points_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.points_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.points_id_seq OWNER TO postgres;

--
-- Name: points_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.points_id_seq OWNED BY public.points.id;


--
-- Name: scores; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.scores (
    id integer NOT NULL,
    pseudo character varying(20) NOT NULL,
    temps_secondes integer NOT NULL,
    erreurs integer DEFAULT 0 NOT NULL,
    triche boolean DEFAULT false NOT NULL,
    score integer NOT NULL,
    date_partie timestamp without time zone DEFAULT now() NOT NULL,
    CONSTRAINT scores_erreurs_check CHECK ((erreurs >= 0)),
    CONSTRAINT scores_score_check CHECK ((score >= 0)),
    CONSTRAINT scores_temps_secondes_check CHECK ((temps_secondes >= 0))
);


ALTER TABLE public.scores OWNER TO postgres;

--
-- Name: scores_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.scores_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.scores_id_seq OWNER TO postgres;

--
-- Name: scores_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.scores_id_seq OWNED BY public.scores.id;


--
-- Name: objets id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.objets ALTER COLUMN id SET DEFAULT nextval('public.objets_id_seq'::regclass);


--
-- Name: points id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.points ALTER COLUMN id SET DEFAULT nextval('public.points_id_seq'::regclass);


--
-- Name: scores id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.scores ALTER COLUMN id SET DEFAULT nextval('public.scores_id_seq'::regclass);


--
-- Data for Name: objets; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.objets VALUES (5, 'Dragon de jade', 'Le précieux dragon de jade de la dynastie Ming dérobé au Louvre.', '0101000020E61000007A36AB3E575B024090A0F831E66E4840', 'recuperation', 18, 'dragon.png', NULL, 7, false, NULL, NULL);
INSERT INTO public.objets VALUES (1, 'Sceau impérial', 'Un sceau ancien portant le symbole d’un dragon. Il pourrait permettre d’ouvrir un coffret.', '0101000020E610000039D6C56D348002401B0DE02D90704840', 'recuperation', 17, 'sceau.png', NULL, NULL, true, NULL, NULL);
INSERT INTO public.objets VALUES (6, 'Téléphone de la victime', 'Le téléphone d’Alexandre Moreau. Il est verrouillé par un code à quatre chiffres.', '0101000020E6100000AA8251499D800240B8AF03E78C704840', 'recuperation', 16, 'telephone.png', '1409', NULL, true, NULL, NULL);
INSERT INTO public.objets VALUES (7, 'Dossier du trafic international', 'Un dossier confidentiel contenant des certificats falsifiés, des transactions financières et des conversations compromettantes.', '0101000020E61000007B14AE47E17A024075931804566E4840', 'recuperation', 17, 'dossier.png', NULL, 4, false, 5, NULL);
INSERT INTO public.objets VALUES (2, 'Coffret en laque', 'Un coffret ancien portant le même symbole que le sceau impérial.', '0101000020E610000083C0CAA1457602404E62105839704840', 'deblocage_objet', 17, 'coffret.png', NULL, 1, true, 3, 'Ce coffret porte une empreinte impériale. Un objet correspondant pourrait permettre de l''ouvrir.');
INSERT INTO public.objets VALUES (3, 'Manuscrit ancien', 'Un manuscrit consacré à la dynastie Ming.', '0101000020E6100000B6847CD0B359024082E2C798BB6E4840', 'code', 16, 'manuscrit.png', '1368', 2, false, 4, 'Le manuscrit contient une référence au début de la dynastie Ming.');
INSERT INTO public.objets VALUES (4, 'Archives confidentielles', 'Des documents protégés par un code. Examinez les conversations du téléphone de la victime.', '0101000020E61000000C022B8716590240499D8026C26E4840', 'deblocage_code', 17, 'archives.png', '1368', 3, false, 7, 'Un code à quatre chiffres protège ces archives. Consultez le manuscrit et les conversations de la victime.');


--
-- Data for Name: points; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.points VALUES (1, 'Paris', '0101000020E6100000A835CD3B4ED1024076E09C11A56D4840');
INSERT INTO public.points VALUES (2, 'Lyon', '0101000020E61000009D11A5BDC15713406F1283C0CAE14640');
INSERT INTO public.points VALUES (3, 'Marseille', '0101000020E6100000423EE8D9AC7A1540CBA145B6F3A54540');


--
-- Data for Name: scores; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: spatial_ref_sys; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: geocode_settings; Type: TABLE DATA; Schema: tiger; Owner: postgres
--



--
-- Data for Name: pagc_gaz; Type: TABLE DATA; Schema: tiger; Owner: postgres
--



--
-- Data for Name: pagc_lex; Type: TABLE DATA; Schema: tiger; Owner: postgres
--



--
-- Data for Name: pagc_rules; Type: TABLE DATA; Schema: tiger; Owner: postgres
--



--
-- Data for Name: topology; Type: TABLE DATA; Schema: topology; Owner: postgres
--



--
-- Data for Name: layer; Type: TABLE DATA; Schema: topology; Owner: postgres
--



--
-- Name: objets_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.objets_id_seq', 7, true);


--
-- Name: points_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.points_id_seq', 3, true);


--
-- Name: scores_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.scores_id_seq', 1, false);


--
-- Name: topology_id_seq; Type: SEQUENCE SET; Schema: topology; Owner: postgres
--

SELECT pg_catalog.setval('topology.topology_id_seq', 1, false);


--
-- Name: objets objets_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.objets
    ADD CONSTRAINT objets_pkey PRIMARY KEY (id);


--
-- Name: points points_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.points
    ADD CONSTRAINT points_pkey PRIMARY KEY (id);


--
-- Name: scores scores_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.scores
    ADD CONSTRAINT scores_pkey PRIMARY KEY (id);


--
-- Name: idx_scores_classement; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_scores_classement ON public.scores USING btree (score DESC, temps_secondes);


--
-- Name: objets objets_objet_libere_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.objets
    ADD CONSTRAINT objets_objet_libere_fkey FOREIGN KEY (objet_libere) REFERENCES public.objets(id);


--
-- Name: objets objets_objet_requis_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.objets
    ADD CONSTRAINT objets_objet_requis_fkey FOREIGN KEY (objet_requis) REFERENCES public.objets(id);


--
-- PostgreSQL database dump complete
--

