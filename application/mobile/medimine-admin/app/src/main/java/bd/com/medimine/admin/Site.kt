package bd.com.medimine.admin

import android.net.Uri

/** The addresses the app opens. The website decides what each staff role may see. */
object Site {
    const val BASE = BuildConfig.SITE_URL
    const val MHS = "https://mhs.medimine.com.bd"

    const val LOGIN = "$BASE/staff-login"
    const val LOGOUT = "$BASE/site/logout"
    const val DASHBOARD = "$BASE/admin/admin/dashboard"
    const val INVESTORS = "$BASE/admin/manage_investment/investor_list"
    const val HAO = "$BASE/hao-portal/admin?lang=en"
    const val TASKS = "$BASE/admin/task_management/dashboard"

    /** Origins that may talk to the app (printing and saving files). */
    val origins = setOf(BASE, MHS)

    private val base = Uri.parse(BASE)
    private val hosts = setOf(base.host, "www.${base.host}", Uri.parse(MHS).host)

    fun isOurs(uri: Uri) =
        (uri.scheme == "https" || uri.scheme == base.scheme) && uri.host in hosts

    private fun path(url: String?) = Uri.parse(url ?: "").path.orEmpty().trimEnd('/')

    fun isStaffLogin(url: String?) = path(url) == "/staff-login"
    fun isOldLogin(url: String?) = path(url) == "/site/login"
    fun isDashboard(url: String?) = path(url) == "/admin/admin/dashboard"
    fun isStaffPage(url: String?) =
        path(url).let { it.startsWith("/admin/") || it.startsWith("/hao-portal/admin") }

    class Shortcut(val label: String, val icon: Int, val url: String)
    class Section(val title: String, val items: List<Shortcut>)

    val sections = listOf(
        Section("Investors and HAO", listOf(
            Shortcut("Investor list", R.drawable.ic_group, INVESTORS),
            Shortcut("HAO applications", R.drawable.ic_verified, HAO),
            Shortcut("Investment dashboard", R.drawable.ic_chart, "$BASE/admin/manage_investment"),
            Shortcut("Pending investors", R.drawable.ic_person, "$BASE/admin/manage_investment/staff_list/pending"),
            Shortcut("Pending investments", R.drawable.ic_money, "$BASE/admin/manage_investment/investments/pending"),
            Shortcut("Add investor", R.drawable.ic_add_person, "$BASE/admin/manage_investment/add_investor"),
        )),
        Section("Daily work", listOf(
            Shortcut("Dashboard", R.drawable.ic_chart, DASHBOARD),
            Shortcut("Tasks", R.drawable.ic_task, TASKS),
            Shortcut("Appointments", R.drawable.ic_calendar, "$BASE/admin/appointment/index"),
            Shortcut("Patients", R.drawable.ic_person, "$BASE/admin/patient/search"),
            Shortcut("Billing", R.drawable.ic_receipt, "$BASE/admin/bill/dashboard"),
            Shortcut("Pharmacy", R.drawable.ic_pharmacy, "$BASE/admin/pharmacy/bill"),
            Shortcut("Pathology", R.drawable.ic_lab, "$BASE/admin/pathology/gettestreportbatch"),
            Shortcut("Notifications", R.drawable.ic_bell, "$BASE/admin/systemnotification"),
        )),
        Section("Staff and accounts", listOf(
            Shortcut("Staff", R.drawable.ic_group, "$BASE/admin/staff"),
            Shortcut("HR dashboard", R.drawable.ic_chart, "$BASE/admin/hr/dashboard"),
            Shortcut("Leave", R.drawable.ic_leave, "$BASE/admin/leave_application"),
            Shortcut("Income", R.drawable.ic_income, "$BASE/admin/income"),
            Shortcut("Expense", R.drawable.ic_expense, "$BASE/admin/expense"),
            Shortcut("Finance report", R.drawable.ic_receipt, "$BASE/admin/report/finance"),
        )),
        Section("Medimine Health System", listOf(
            Shortcut("MHS portal", R.drawable.ic_hospital, "$MHS/"),
        )),
    )
}
