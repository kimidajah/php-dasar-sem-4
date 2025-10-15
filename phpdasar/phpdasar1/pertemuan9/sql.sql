CREATE TABLE dosen2 (
    nama VARCHAR(50) not null,
    nidn int(10) not null,
    email VARCHAR(50) not null,
    prodi VARCHAR(50) not null
) engine = innodb;

alter table dosen2
add foto VARCHAR(50) not null;

desc dosen2;

INSERT into dosen2(nama, nidn, email, prodi, foto) VALUES
("")