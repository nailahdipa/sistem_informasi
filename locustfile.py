from locust import HttpUser, task, between


class BaseLaravelUser(HttpUser):
    wait_time = between(1, 3)
    abstract = True

    email = ""
    password = ""

    def login(self):
        response = self.client.get("/login")

        token = ""

        if 'name="_token"' in response.text:
            token = response.text.split('name="_token" value="')[1].split('"')[0]

        self.client.post(
            "/login",
            data={
                "_token": token,
                "email": self.email,
                "password": self.password
            }
        )


class AdminUser(BaseLaravelUser):
    email = "admin@gmail.com"
    password = "123456"
    weight = 1

    def on_start(self):
        self.login()

    @task(3)
    def dashboard(self):
        self.client.get("/dashboard")

    @task(2)
    def data_dokumen(self):
        self.client.get("/izin")

    @task(1)
    def kelola_perusahaan(self):
        self.client.get("/perusahaan")

    @task(1)
    def kelola_user(self):
        self.client.get("/user")

    @task(1)
    def riwayat(self):
        self.client.get("/riwayat-admin")


class StaffUser(BaseLaravelUser):
    email = "staff@gmail.com"
    password = "123456"
    weight = 2

    def on_start(self):
        self.login()

    @task(3)
    def dashboard(self):
        self.client.get("/dashboard")

    @task(3)
    def verifikasi_dokumen(self):
        self.client.get("/izin")

    @task(1)
    def notifikasi(self):
        self.client.get("/notifikasi")


class PerusahaanUser(BaseLaravelUser):
    email = "perusahaan@gmail.com"
    password = "123456"
    weight = 7

    def on_start(self):
        self.login()

    @task(3)
    def dashboard(self):
        self.client.get("/dashboard")

    @task(4)
    def dokumen_saya(self):
        self.client.get("/izin")

    @task(1)
    def ajukan_dokumen(self):
        self.client.get("/izin/create")

    @task(1)
    def notifikasi(self):
        self.client.get("/notifikasi")

    @task(1)
    def profile(self):
        self.client.get("/profile")