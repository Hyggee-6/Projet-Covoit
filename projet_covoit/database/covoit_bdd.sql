------------------------------------------------------------
-- Table: users
------------------------------------------------------------

CREATE TABLE users(
        id                      Integer NOT NULL ,
        username                Varchar (50) NOT NULL UNIQUE ,
        email                   Varchar (255) NOT NULL UNIQUE ,
        password                Varchar (255) NOT NULL ,
        email_verified_at       Datetime ,
        verification_code_hash  Varchar (255) ,
        verification_expires    Datetime ,
        verification_attempts   Integer NOT NULL ,
        verification_sent_at    Datetime ,
        created                 Datetime NOT NULL ,
        modified                Datetime NOT NULL
	,CONSTRAINT users_PK PRIMARY KEY (id)
);


------------------------------------------------------------
-- Table: trips
------------------------------------------------------------

CREATE TABLE trips(
        id              Integer NOT NULL ,
        departure_city  Varchar (100) NOT NULL ,
        arrival_city    Varchar (100) NOT NULL ,
        departure_time  Datetime NOT NULL ,
        arrival_time    Datetime NOT NULL ,
        seats           Integer NOT NULL ,
        created         Datetime NOT NULL ,
        modified        Datetime NOT NULL ,
        driver_id       Integer NOT NULL
	,CONSTRAINT trips_PK PRIMARY KEY (id)

	,CONSTRAINT trips_users_FK FOREIGN KEY (driver_id) REFERENCES users(id)
);


------------------------------------------------------------
-- Table: bookings
------------------------------------------------------------

CREATE TABLE bookings(
        id            Integer NOT NULL ,
        seats         Integer NOT NULL ,
        status        Varchar (20) NOT NULL ,
        created       Datetime NOT NULL ,
        modified      Datetime NOT NULL ,
        trip_id       Integer NOT NULL ,
        passenger_id  Integer NOT NULL
	,CONSTRAINT bookings_PK PRIMARY KEY (id)

	,CONSTRAINT bookings_trips_FK FOREIGN KEY (trip_id) REFERENCES trips(id)
	,CONSTRAINT bookings_users0_FK FOREIGN KEY (passenger_id) REFERENCES users(id)
);