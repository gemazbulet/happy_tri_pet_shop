--
-- PostgreSQL database dump
--

\restrict 4A5SKIEQ0Cyh1zK2WBSPE9PyxP5ZzaUcI3QgsO4L6ejL7uwbnYnM1CeoYxvzcLM

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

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

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: admin; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.admin (
    adminid character varying(10) NOT NULL,
    penggunaid character varying(10) NOT NULL,
    tingkatan character varying(20) NOT NULL,
    hak_akses character varying(50) NOT NULL
);


ALTER TABLE public.admin OWNER TO postgres;

--
-- Name: cabang; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cabang (
    cabangid character varying(10) NOT NULL,
    nama_cabang character varying(100) NOT NULL,
    alamat character varying(255) NOT NULL,
    no_telp character varying(15) NOT NULL,
    status_aktif boolean NOT NULL
);


ALTER TABLE public.cabang OWNER TO postgres;

--
-- Name: detail_pesanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_pesanan (
    detailpesananid character varying(10) NOT NULL,
    pesananid character varying(10) NOT NULL,
    produkid character varying(10) NOT NULL,
    jumlah integer NOT NULL,
    subtotal numeric(12,2) NOT NULL
);


ALTER TABLE public.detail_pesanan OWNER TO postgres;

--
-- Name: kategori; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.kategori (
    kategoriid character varying(10) NOT NULL,
    nama_kategori character varying(50) NOT NULL,
    deskripsi text
);


ALTER TABLE public.kategori OWNER TO postgres;

--
-- Name: pelanggan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pelanggan (
    pelangganid character varying(10) NOT NULL,
    penggunaid character varying(10) NOT NULL,
    alamat character varying(255) NOT NULL,
    tanggal_daftar date NOT NULL
);


ALTER TABLE public.pelanggan OWNER TO postgres;

--
-- Name: pembayaran; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pembayaran (
    pembayaranid character varying(10) NOT NULL,
    pesananid character varying(10) NOT NULL,
    tanggal_bayar date,
    metode_pembayaran character varying(30) NOT NULL,
    jumlah_bayar numeric(12,2) NOT NULL,
    status_pembayaran character varying(20) NOT NULL
);


ALTER TABLE public.pembayaran OWNER TO postgres;

--
-- Name: pengguna; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengguna (
    penggunaid character varying(10) NOT NULL,
    nama character varying(100) NOT NULL,
    email character varying(100) NOT NULL,
    kata_sandi character varying(255) NOT NULL,
    no_hp character varying(15) NOT NULL,
    peran character varying(10) NOT NULL,
    status_aktif boolean NOT NULL
);


ALTER TABLE public.pengguna OWNER TO postgres;

--
-- Name: pengiriman; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengiriman (
    pengirimanid character varying(10) NOT NULL,
    pesananid character varying(10) NOT NULL,
    no_resi character varying(30),
    tanggal_kirim date,
    estimasi_tiba date,
    status_pengiriman character varying(20) NOT NULL,
    alamat_tujuan character varying(255) NOT NULL
);


ALTER TABLE public.pengiriman OWNER TO postgres;

--
-- Name: pesanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pesanan (
    pesananid character varying(10) NOT NULL,
    pelangganid character varying(10) NOT NULL,
    adminid character varying(10),
    tanggal_pesan date NOT NULL,
    status_pesanan character varying(20) NOT NULL,
    total_harga numeric(12,2) NOT NULL
);


ALTER TABLE public.pesanan OWNER TO postgres;

--
-- Name: produk; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.produk (
    produkid character varying(10) NOT NULL,
    kategoriid character varying(10) NOT NULL,
    nama_produk character varying(100) NOT NULL,
    deskripsi text,
    harga numeric(12,2) NOT NULL
);


ALTER TABLE public.produk OWNER TO postgres;

--
-- Name: stok; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.stok (
    stokid character varying(10) NOT NULL,
    cabangid character varying(10) NOT NULL,
    produkid character varying(10) NOT NULL,
    jumlah_stok integer NOT NULL
);


ALTER TABLE public.stok OWNER TO postgres;

--
-- Data for Name: admin; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.admin (adminid, penggunaid, tingkatan, hak_akses) FROM stdin;
A01	U06	Owner	Akses penuh (semua modul)
A02	U07	Admin Operasional	Kelola produk, stok, dan pesanan
\.


--
-- Data for Name: cabang; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cabang (cabangid, nama_cabang, alamat, no_telp, status_aktif) FROM stdin;
C01	Happy Tri Pet Shop Pusat	Jl. Raya Pajajaran No. 45, Bogor Timur, Kota Bogor	0251-8312001	t
C02	Happy Tri Cabang Dramaga	Jl. Raya Dramaga No. 18, Dramaga, Kab. Bogor	0251-8312002	t
C03	Happy Tri Cabang Baranangsiang	Jl. Raya Baranangsiang No. 7, Bogor Timur, Kota Bogor	0251-8312003	t
C04	Happy Tri Cabang Tajur	Jl. Raya Tajur No. 31, Bogor Timur, Kota Bogor	0251-8312004	t
C05	Happy Tri Cabang Sentul	Jl. Sentul Raya No. 22, Babakan Madang, Kab. Bogor	0251-8312005	t
C06	Happy Tri Cabang Cibinong	Jl. Raya Bogor Km. 43 No. 9, Cibinong, Kab. Bogor	021-87912006	t
C07	Happy Tri Cabang Ciawi	Jl. Raya Puncak No. 15, Ciawi, Kab. Bogor	0251-8312007	t
\.


--
-- Data for Name: detail_pesanan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detail_pesanan (detailpesananid, pesananid, produkid, jumlah, subtotal) FROM stdin;
DP01	PS01	PR07	5	90000.00
DP02	PS02	PR01	2	90000.00
DP03	PS03	PR02	1	120000.00
DP04	PS04	PR03	3	165000.00
DP05	PS05	PR05	1	275000.00
DP06	PS06	PR04	2	70000.00
DP07	PS07	PR06	1	85000.00
DP08	PS08	PR04	1	35000.00
\.


--
-- Data for Name: kategori; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.kategori (kategoriid, nama_kategori, deskripsi) FROM stdin;
K01	Makanan Kucing	Makanan kering dan basah untuk kucing
K02	Makanan Anjing	Makanan kering dan basah untuk anjing
K03	Pasir dan Kebersihan	Pasir kucing dan perlengkapan kebersihan hewan
K04	Aksesoris	Kalung, tali tuntun, dan mainan hewan
K05	Kandang dan Tempat Tidur	Kandang, carrier, dan alas tidur hewan
K06	Vitamin dan Suplemen	Vitamin dan suplemen kesehatan hewan
K07	Makanan Ikan Hias	\N
\.


--
-- Data for Name: pelanggan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pelanggan (pelangganid, penggunaid, alamat, tanggal_daftar) FROM stdin;
P01	U01	Jl. Kenanga No. 5, Tanah Sareal, Kota Bogor	2025-03-12
P02	U02	Jl. Pandu Raya No. 20, Bogor Utara, Kota Bogor	2025-06-21
P03	U03	Jl. Dramaga Cantik Blok C2, Dramaga, Kab. Bogor	2025-09-05
P04	U04	Perum Bukit Cimanggu City Blok B3 No. 8, Bogor Barat, Kota Bogor	2026-01-18
P05	U05	Jl. Mawar Raya No. 14, Sukasari, Kota Bogor	2026-02-27
\.


--
-- Data for Name: pembayaran; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pembayaran (pembayaranid, pesananid, tanggal_bayar, metode_pembayaran, jumlah_bayar, status_pembayaran) FROM stdin;
PB01	PS01	2026-10-02	QRIS	90000.00	Lunas
PB02	PS02	2026-10-10	Transfer Bank BCA	90000.00	Lunas
PB03	PS03	2026-10-24	E-Wallet GoPay	120000.00	Lunas
PB04	PS04	2026-11-08	Transfer Bank Mandiri	165000.00	Lunas
PB05	PS05	2026-11-09	QRIS	275000.00	Lunas
PB06	PS06	2026-11-12	E-Wallet ShopeePay	70000.00	Lunas
PB07	PS07	\N	Transfer Bank BCA	85000.00	Belum Dibayar
\.


--
-- Data for Name: pengguna; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pengguna (penggunaid, nama, email, kata_sandi, no_hp, peran, status_aktif) FROM stdin;
U01	Andi Pratama	andi.pratama@gmail.com	hash_U01_9f3a1c7e	81211100101	pelanggan	t
U02	Budi Santoso	budi.santoso@gmail.com	hash_U02_4b7d82a1	81322200202	pelanggan	t
U03	Citra Lestari	citra.lestari@yahoo.com	hash_U03_c61e90f4	85733300303	pelanggan	t
U04	Dewi Anggraini	dewi.anggraini@gmail.com	hash_U04_7a2d5e38	81944400404	pelanggan	t
U05	Eko Prasetyo	eko.prasetyo@outlook.com	hash_U05_e08b13c6	87855500505	pelanggan	f
U06	Fajar Nugroho	fajar.nugroho@happytripetshop.id	hash_U06_2d94af70	81266600606	admin	t
U07	Gita Permata	gita.permata@happytripetshop.id	hash_U07_b35c6e29	82177700707	admin	t
\.


--
-- Data for Name: pengiriman; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pengiriman (pengirimanid, pesananid, no_resi, tanggal_kirim, estimasi_tiba, status_pengiriman, alamat_tujuan) FROM stdin;
PG01	PS01	JNE2610030001	2026-10-03	2026-10-05	Terkirim	Jl. Mawar Raya No. 14, Sukasari, Kota Bogor
PG02	PS02	JNT2610110002	2026-10-11	2026-10-13	Terkirim	Jl. Kenanga No. 5, Tanah Sareal, Kota Bogor
PG03	PS03	SCP2610250003	2026-10-25	2026-10-27	Terkirim	Jl. Pandu Raya No. 20, Bogor Utara, Kota Bogor
PG04	PS04	JNE2611100004	2026-11-10	2026-11-14	Dalam Perjalanan	Jl. Dramaga Cantik Blok C2, Dramaga, Kab. Bogor
PG05	PS05	JNT2611110005	2026-11-11	2026-11-15	Dalam Perjalanan	Perum Bukit Cimanggu City Blok B3 No. 8, Bogor Barat, Kota Bogor
PG06	PS06	\N	\N	2026-11-16	Dikemas	Jl. Kenanga No. 5, Tanah Sareal, Kota Bogor
PG07	PS07	\N	\N	\N	Belum Dikirim	Jl. Pandu Raya No. 20, Bogor Utara, Kota Bogor
\.


--
-- Data for Name: pesanan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pesanan (pesananid, pelangganid, adminid, tanggal_pesan, status_pesanan, total_harga) FROM stdin;
PS01	P05	A01	2026-10-02	Selesai	90000.00
PS02	P01	A02	2026-10-10	Selesai	90000.00
PS03	P02	A01	2026-10-24	Selesai	120000.00
PS04	P03	A02	2026-11-08	Dikirim	165000.00
PS05	P04	A01	2026-11-09	Dikirim	275000.00
PS06	P01	A02	2026-11-12	Diproses	70000.00
PS07	P02	\N	2026-11-13	Menunggu	85000.00
PS08	P04	\N	2026-11-22	Dibatalkan	35000.00
\.


--
-- Data for Name: produk; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.produk (produkid, kategoriid, nama_produk, deskripsi, harga) FROM stdin;
PR01	K01	Makanan Kucing 1 Kg	Makanan kering kucing dewasa rasa tuna	45000.00
PR02	K02	Makanan Anjing 3 Kg	Makanan kering anjing dewasa rasa ayam	120000.00
PR03	K03	Pasir Kucing Gumpal 5 L	Pasir bentonit gumpal aroma lavender	55000.00
PR04	K04	Kalung Anjing Reflektif Ukuran M	Kalung nilon dengan strip reflektif	35000.00
PR05	K05	Kandang Lipat Kucing Ukuran M	Kandang besi lipat dengan alas plastik	275000.00
PR06	K06	Vitamin Bulu Kucing 60 Tablet	Vitamin untuk bulu sehat dan mengurangi rontok	85000.00
PR07	K07	Pakan Ikan Hias 100 g	\N	18000.00
\.


--
-- Data for Name: stok; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.stok (stokid, cabangid, produkid, jumlah_stok) FROM stdin;
ST01	C01	PR01	120
ST02	C02	PR02	45
ST03	C03	PR03	60
ST04	C04	PR04	150
ST05	C05	PR05	18
ST06	C06	PR06	35
ST07	C07	PR07	200
\.


--
-- Name: admin admin_penggunaid_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin
    ADD CONSTRAINT admin_penggunaid_key UNIQUE (penggunaid);


--
-- Name: admin admin_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin
    ADD CONSTRAINT admin_pkey PRIMARY KEY (adminid);


--
-- Name: cabang cabang_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cabang
    ADD CONSTRAINT cabang_pkey PRIMARY KEY (cabangid);


--
-- Name: detail_pesanan detail_pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_pkey PRIMARY KEY (detailpesananid);


--
-- Name: kategori kategori_nama_kategori_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kategori
    ADD CONSTRAINT kategori_nama_kategori_key UNIQUE (nama_kategori);


--
-- Name: kategori kategori_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kategori
    ADD CONSTRAINT kategori_pkey PRIMARY KEY (kategoriid);


--
-- Name: pelanggan pelanggan_penggunaid_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_penggunaid_key UNIQUE (penggunaid);


--
-- Name: pelanggan pelanggan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_pkey PRIMARY KEY (pelangganid);


--
-- Name: pembayaran pembayaran_pesananid_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pesananid_key UNIQUE (pesananid);


--
-- Name: pembayaran pembayaran_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pkey PRIMARY KEY (pembayaranid);


--
-- Name: pengguna pengguna_email_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengguna
    ADD CONSTRAINT pengguna_email_key UNIQUE (email);


--
-- Name: pengguna pengguna_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengguna
    ADD CONSTRAINT pengguna_pkey PRIMARY KEY (penggunaid);


--
-- Name: pengiriman pengiriman_no_resi_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengiriman
    ADD CONSTRAINT pengiriman_no_resi_key UNIQUE (no_resi);


--
-- Name: pengiriman pengiriman_pesananid_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengiriman
    ADD CONSTRAINT pengiriman_pesananid_key UNIQUE (pesananid);


--
-- Name: pengiriman pengiriman_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengiriman
    ADD CONSTRAINT pengiriman_pkey PRIMARY KEY (pengirimanid);


--
-- Name: pesanan pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_pkey PRIMARY KEY (pesananid);


--
-- Name: produk produk_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk
    ADD CONSTRAINT produk_pkey PRIMARY KEY (produkid);


--
-- Name: stok stok_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stok
    ADD CONSTRAINT stok_pkey PRIMARY KEY (stokid);


--
-- Name: admin admin_penggunaid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin
    ADD CONSTRAINT admin_penggunaid_fkey FOREIGN KEY (penggunaid) REFERENCES public.pengguna(penggunaid);


--
-- Name: detail_pesanan detail_pesanan_pesananid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_pesananid_fkey FOREIGN KEY (pesananid) REFERENCES public.pesanan(pesananid);


--
-- Name: detail_pesanan detail_pesanan_produkid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_produkid_fkey FOREIGN KEY (produkid) REFERENCES public.produk(produkid);


--
-- Name: pelanggan pelanggan_penggunaid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_penggunaid_fkey FOREIGN KEY (penggunaid) REFERENCES public.pengguna(penggunaid);


--
-- Name: pembayaran pembayaran_pesananid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pesananid_fkey FOREIGN KEY (pesananid) REFERENCES public.pesanan(pesananid);


--
-- Name: pengiriman pengiriman_pesananid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengiriman
    ADD CONSTRAINT pengiriman_pesananid_fkey FOREIGN KEY (pesananid) REFERENCES public.pesanan(pesananid);


--
-- Name: pesanan pesanan_adminid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_adminid_fkey FOREIGN KEY (adminid) REFERENCES public.admin(adminid);


--
-- Name: pesanan pesanan_pelangganid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_pelangganid_fkey FOREIGN KEY (pelangganid) REFERENCES public.pelanggan(pelangganid);


--
-- Name: produk produk_kategoriid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk
    ADD CONSTRAINT produk_kategoriid_fkey FOREIGN KEY (kategoriid) REFERENCES public.kategori(kategoriid);


--
-- Name: stok stok_cabangid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stok
    ADD CONSTRAINT stok_cabangid_fkey FOREIGN KEY (cabangid) REFERENCES public.cabang(cabangid);


--
-- Name: stok stok_produkid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stok
    ADD CONSTRAINT stok_produkid_fkey FOREIGN KEY (produkid) REFERENCES public.produk(produkid);


--
-- PostgreSQL database dump complete
--

\unrestrict 4A5SKIEQ0Cyh1zK2WBSPE9PyxP5ZzaUcI3QgsO4L6ejL7uwbnYnM1CeoYxvzcLM

