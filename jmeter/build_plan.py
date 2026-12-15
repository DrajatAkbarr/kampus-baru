import argparse
from xml.sax.saxutils import escape, quoteattr

XSRF = "${__urldecode(${COOKIE_XSRF-TOKEN})}"
MIX = {"login": 0.10, "cari": 0.60, "laporan": 0.10, "tulis": 0.20}


def component(name):
    return '"component":"' + name.replace("/", "\\/") + '"'


def prop(kind, name, value):
    return f'<{kind} name="{name}">{escape(str(value))}</{kind}>'


def tree(element, children=""):
    return f"{element}\n<hashTree>\n{children}</hashTree>\n"


def argument(name, value, encode=True):
    return (
        f'<elementProp name={quoteattr(name)} elementType="HTTPArgument">'
        f'{prop("boolProp", "HTTPArgument.always_encode", str(encode).lower())}'
        f'{prop("stringProp", "Argument.value", value)}'
        f'{prop("stringProp", "Argument.metadata", "=")}'
        f'{prop("boolProp", "HTTPArgument.use_equals", "true")}'
        f'{prop("stringProp", "Argument.name", name)}'
        "</elementProp>"
    )


def headers(pairs):
    items = "".join(
        '<elementProp name="" elementType="Header">'
        f'{prop("stringProp", "Header.name", n)}{prop("stringProp", "Header.value", v)}'
        "</elementProp>"
        for n, v in pairs
    )
    return tree(
        '<HeaderManager guiclass="HeaderPanel" testclass="HeaderManager" testname="Header" enabled="true">'
        f'<collectionProp name="HeaderManager.headers">{items}</collectionProp></HeaderManager>'
    )


def assertion(label, field, kind, expected):
    return tree(
        f'<ResponseAssertion guiclass="AssertionGui" testclass="ResponseAssertion" testname={quoteattr(label)} enabled="true">'
        f'<collectionProp name="Asserion.test_strings">{prop("stringProp", "1", expected)}</collectionProp>'
        f'{prop("stringProp", "Assertion.custom_message", "")}'
        f'{prop("stringProp", "Assertion.test_field", field)}'
        f'{prop("boolProp", "Assertion.assume_success", "false")}'
        f'{prop("intProp", "Assertion.test_type", kind)}'
        "</ResponseAssertion>"
    )


def sampler(name, host, port, path, method="GET", params=(), body=None, extra_headers=(), expect=None):
    if body is not None:
        args = f'<collectionProp name="Arguments.arguments">{argument("", body, False)}</collectionProp>'
    else:
        args = f'<collectionProp name="Arguments.arguments">{"".join(argument(n, v) for n, v in params)}</collectionProp>'
    element = (
        f'<HTTPSamplerProxy guiclass="HttpTestSampleGui" testclass="HTTPSamplerProxy" testname={quoteattr(name)} enabled="true">'
        f'{prop("boolProp", "HTTPSampler.postBodyRaw", str(body is not None).lower())}'
        f'<elementProp name="HTTPsampler.Arguments" elementType="Arguments" guiclass="HTTPArgumentsPanel" testclass="Arguments" enabled="true">{args}</elementProp>'
        f'{prop("stringProp", "HTTPSampler.domain", host)}'
        f'{prop("stringProp", "HTTPSampler.port", port)}'
        f'{prop("stringProp", "HTTPSampler.protocol", "http")}'
        f'{prop("stringProp", "HTTPSampler.path", path)}'
        f'{prop("stringProp", "HTTPSampler.method", method)}'
        f'{prop("boolProp", "HTTPSampler.follow_redirects", "true")}'
        f'{prop("boolProp", "HTTPSampler.auto_redirects", "false")}'
        f'{prop("boolProp", "HTTPSampler.use_keepalive", "true")}'
        f'{prop("boolProp", "HTTPSampler.DO_MULTIPART_POST", "false")}'
        f'{prop("stringProp", "HTTPSampler.connect_timeout", "10000")}'
        f'{prop("stringProp", "HTTPSampler.response_timeout", "60000")}'
        "</HTTPSamplerProxy>"
    )
    children = ""
    if extra_headers:
        children += headers(extra_headers)
    children += assertion(f"{name} kode 200", "Assertion.response_code", 8, "200")
    if expect:
        children += assertion(f"{name} isi", "Assertion.response_data", 16, expect)
    return tree(element, children)


def transaction(name, *samplers):
    return tree(
        f'<TransactionController guiclass="TransactionControllerGui" testclass="TransactionController" testname={quoteattr(name)} enabled="true">'
        f'{prop("boolProp", "TransactionController.includeTimers", "false")}'
        f'{prop("boolProp", "TransactionController.parent", "true")}'
        "</TransactionController>",
        "".join(samplers),
    )


def once_only(*children):
    return tree(
        '<OnceOnlyController guiclass="OnceOnlyControllerGui" testclass="OnceOnlyController" testname="Sekali per pengguna" enabled="true"/>',
        "".join(children),
    )


def cookie_manager(clear_each_iteration=False):
    return tree(
        '<CookieManager guiclass="CookiePanel" testclass="CookieManager" testname="HTTP Cookie Manager" enabled="true">'
        '<collectionProp name="CookieManager.cookies"/>'
        f'{prop("boolProp", "CookieManager.clearEachIteration", str(clear_each_iteration).lower())}'
        f'{prop("boolProp", "CookieManager.controlledByThreadGroup", "false")}'
        "</CookieManager>"
    )


def csv_data(name, filename, variables):
    return tree(
        f'<CSVDataSet guiclass="TestBeanGUI" testclass="CSVDataSet" testname={quoteattr(name)} enabled="true">'
        f'{prop("stringProp", "delimiter", ",")}'
        f'{prop("stringProp", "fileEncoding", "UTF-8")}'
        f'{prop("stringProp", "filename", "${__P(data_dir,contoh-data)}/" + filename)}'
        f'{prop("boolProp", "ignoreFirstLine", "false")}'
        f'{prop("boolProp", "quotedData", "false")}'
        f'{prop("boolProp", "recycle", "true")}'
        f'{prop("stringProp", "shareMode", "shareMode.group")}'
        f'{prop("boolProp", "stopThread", "false")}'
        f'{prop("stringProp", "variableNames", variables)}'
        "</CSVDataSet>"
    )


def think_timer():
    return tree(
        '<UniformRandomTimer guiclass="UniformRandomTimerGui" testclass="UniformRandomTimer" testname="Think time" enabled="true">'
        f'{prop("stringProp", "ConstantTimer.delay", "${__P(think_min,1000)}")}'
        f'{prop("stringProp", "RandomTimer.range", "${__P(think_range,2000)}")}'
        "</UniformRandomTimer>"
    )


def thread_group(name, threads, ramp, duration, children):
    return tree(
        f'<ThreadGroup guiclass="ThreadGroupGui" testclass="ThreadGroup" testname={quoteattr(name)} enabled="true">'
        f'{prop("stringProp", "ThreadGroup.on_sample_error", "continue")}'
        '<elementProp name="ThreadGroup.main_controller" elementType="LoopController" guiclass="LoopControlPanel" testclass="LoopController" testname="Loop Controller" enabled="true">'
        f'{prop("boolProp", "LoopController.continue_forever", "false")}'
        f'{prop("intProp", "LoopController.loops", "-1")}'
        "</elementProp>"
        f'{prop("stringProp", "ThreadGroup.num_threads", threads)}'
        f'{prop("stringProp", "ThreadGroup.ramp_time", ramp)}'
        f'{prop("boolProp", "ThreadGroup.scheduler", "true")}'
        f'{prop("stringProp", "ThreadGroup.duration", duration)}'
        f'{prop("stringProp", "ThreadGroup.delay", "")}'
        f'{prop("boolProp", "ThreadGroup.same_user_on_next_iteration", "true")}'
        "</ThreadGroup>",
        "".join(children),
    )


def public(path, **kwargs):
    return sampler(host="${PUBLIC_HOST}", port="${PUBLIC_PORT}", path=path, **kwargs)


def admin(path, **kwargs):
    return sampler(host="${ADMIN_HOST}", port="${ADMIN_PORT}", path=path, **kwargs)


def user_login(prefix, role_label):
    return [
        transaction(
            f"{prefix} Halaman masuk",
            public("/masuk", name=f"{prefix} GET /masuk", expect=component("Auth/Login")),
        ),
        transaction(
            f"{prefix} Login {role_label}",
            public(
                "/masuk",
                name=f"{prefix} POST /masuk",
                method="POST",
                params=[("email", "${email}"), ("password", "password")],
                extra_headers=[("X-XSRF-TOKEN", XSRF)],
                expect=component("Dashboard/Mahasiswa" if role_label == "mahasiswa" else "Dashboard/Dosen"),
            ),
        ),
    ]


def admin_login(prefix):
    return [
        transaction(
            f"{prefix} Halaman masuk admin",
            admin("/masuk", name=f"{prefix} GET admin /masuk", expect=component("Admin/Login")),
        ),
        transaction(
            f"{prefix} Login admin",
            admin(
                "/masuk",
                name=f"{prefix} POST admin /masuk",
                method="POST",
                params=[("email", "admin@kampus.test"), ("password", "password")],
                extra_headers=[("X-XSRF-TOKEN", XSRF)],
                expect=component("Admin/Dashboard"),
            ),
        ),
    ]


def scenario_login(threads, ramp, duration):
    body = [
        csv_data("mahasiswa_login", "mahasiswa_login.csv", "email,kode_login"),
        cookie_manager(True),
        think_timer(),
        *user_login("S1", "mahasiswa"),
        transaction(
            "S1 Rekap kehadiran mata kuliah",
            public("/dashboard/kehadiran/${kode_login}", name="S1 GET /dashboard/kehadiran", expect=component("Dashboard/Kehadiran")),
        ),
        transaction(
            "S1 Keluar",
            public(
                "/keluar",
                name="S1 POST /keluar",
                method="POST",
                extra_headers=[("X-XSRF-TOKEN", XSRF)],
                expect=component("Home"),
            ),
        ),
    ]
    return thread_group("S1 Login mahasiswa", threads, ramp, duration, body)


def scenario_cari(threads, ramp, duration):
    body = [
        csv_data("presensi_search", "presensi_search.csv", "nim_awal,kode_mk,status,hal"),
        csv_data("mahasiswa_search", "mahasiswa_search.csv", "kata,jurusan,angkatan,hal_mhs"),
        cookie_manager(),
        think_timer(),
        once_only(*admin_login("S2")),
        transaction(
            "S2 Cari presensi (filter dan paginasi, tabel 1 juta baris)",
            admin(
                "/presensi",
                name="S2 GET admin /presensi",
                params=[("nim", "${nim_awal}"), ("kode_mk", "${kode_mk}"), ("status", "${status}"), ("page", "${hal}")],
                expect=component("Admin/Presensi/Index"),
            ),
        ),
        transaction(
            "S2 Cari mahasiswa",
            admin(
                "/mahasiswa",
                name="S2 GET admin /mahasiswa",
                params=[("q", "${kata}"), ("jurusan", "${jurusan}"), ("angkatan", "${angkatan}"), ("page", "${hal_mhs}")],
                expect=component("Admin/Mahasiswa/Index"),
            ),
        ),
        transaction(
            "S2 Daftar mata kuliah",
            admin("/mata-kuliah", name="S2 GET admin /mata-kuliah", params=[("page", "${__Random(1,8)}")], expect=component("Admin/MataKuliah/Index")),
        ),
    ]
    return thread_group("S2 Cari dan filter", threads, ramp, duration, body)


def scenario_laporan(threads, ramp, duration):
    body = [
        csv_data("report_mk", "report_mk.csv", "kode_laporan"),
        cookie_manager(),
        think_timer(),
        once_only(*admin_login("S3")),
        transaction(
            "S3 Laporan agregasi",
            admin(
                "/laporan",
                name="S3 GET admin /laporan",
                params=[("kode_mk", "${kode_laporan}")],
                expect=component("Admin/Report"),
            ),
        ),
    ]
    return thread_group("S3 Laporan", threads, ramp, duration, body)


def scenario_tulis(threads, ramp, duration):
    body = [
        csv_data("dosen_tulis", "dosen_tulis.csv", "email,kode_tulis,nim1,nim2,nim3,nim4,nim5,st1,st2,st3,st4,st5"),
        cookie_manager(True),
        think_timer(),
        *user_login("S4", "dosen"),
        transaction(
            "S4 Lihat kelas",
            public("/dashboard/kelas/${kode_tulis}", name="S4 GET /dashboard/kelas", expect=component("Dashboard/Kelas")),
        ),
        transaction(
            "S4 Simpan presensi (transaksi multi tabel)",
            public(
                "/dashboard/kelas/${kode_tulis}/pertemuan/16",
                name="S4 POST /dashboard/kelas/pertemuan",
                method="POST",
                params=[
                    ("status[${nim1}]", "${st1}"),
                    ("status[${nim2}]", "${st2}"),
                    ("status[${nim3}]", "${st3}"),
                    ("status[${nim4}]", "${st4}"),
                    ("status[${nim5}]", "${st5}"),
                ],
                extra_headers=[("X-XSRF-TOKEN", XSRF)],
                expect=component("Dashboard/Kelas"),
            ),
        ),
    ]
    return thread_group("S4 Isi presensi (tulis)", threads, ramp, duration, body)


def split(total):
    counts = {key: max(1, round(total * share)) for key, share in MIX.items()}
    counts["cari"] += total - sum(counts.values())
    return counts


def user_variables():
    pairs = [
        ("PUBLIC_HOST", "${__P(public_host,localhost)}"),
        ("PUBLIC_PORT", "${__P(public_port,8000)}"),
        ("ADMIN_HOST", "${__P(admin_host,admin.localhost)}"),
        ("ADMIN_PORT", "${__P(admin_port,8001)}"),
    ]
    items = "".join(
        f'<elementProp name="{name}" elementType="Argument">'
        f'{prop("stringProp", "Argument.name", name)}{prop("stringProp", "Argument.value", value)}{prop("stringProp", "Argument.metadata", "=")}'
        "</elementProp>"
        for name, value in pairs
    )
    return (
        '<elementProp name="TestPlan.user_defined_variables" elementType="Arguments" guiclass="ArgumentsPanel" testclass="Arguments" testname="User Defined Variables" enabled="true">'
        f'<collectionProp name="Arguments.arguments">{items}</collectionProp></elementProp>'
    )


def build(total, ramp, duration, label):
    counts = split(total)
    groups = [
        scenario_login(counts["login"], ramp, duration),
        scenario_cari(counts["cari"], ramp, duration),
        scenario_laporan(counts["laporan"], ramp, duration),
        scenario_tulis(counts["tulis"], ramp, duration),
    ]
    plan = (
        f'<TestPlan guiclass="TestPlanGui" testclass="TestPlan" testname={quoteattr("Presensi Kampus " + label)} enabled="true">'
        f'{prop("boolProp", "TestPlan.functional_mode", "false")}'
        f'{prop("boolProp", "TestPlan.serialize_threadgroups", "false")}'
        f"{user_variables()}</TestPlan>"
    )
    document = (
        '<?xml version="1.0" encoding="UTF-8"?>\n'
        '<jmeterTestPlan version="1.2" properties="5.0" jmeter="5.6.3">\n'
        + "<hashTree>\n"
        + tree(plan, "".join(groups))
        + "</hashTree>\n</jmeterTestPlan>\n"
    )
    return document, counts


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--threads", type=int, required=True)
    parser.add_argument("--ramp", type=int, default=30)
    parser.add_argument("--duration", type=int, default=150)
    parser.add_argument("--label", default="uji")
    parser.add_argument("--out", required=True)
    args = parser.parse_args()
    document, counts = build(args.threads, args.ramp, args.duration, args.label)
    with open(args.out, "w", encoding="utf-8") as handle:
        handle.write(document)
    print(counts)


if __name__ == "__main__":
    main()
