document.addEventListener("DOMContentLoaded", function () {

    const refreshInterval = 30000;

    async function updateDashboardStats() {

        try {

            const response = await fetch("api/dashboard_stats.php", {
                method: "GET",
                cache: "no-store"
            });

            if (!response.ok) {
                throw new Error("Unable to fetch statistics.");
            }

            const result = await response.json();

            if (!result.success) {
                throw new Error(result.message);
            }

            const stats = result.data;

            document.getElementById("totalUsers").textContent =
                stats.totalUsers;

            document.getElementById("totalBuyers").textContent =
                stats.totalBuyers;

            document.getElementById("totalSellers").textContent =
                stats.totalSellers;

            document.getElementById("totalListings").textContent =
                stats.totalListings;

            document.getElementById("availableListings").textContent =
                stats.availableListings;

            document.getElementById("totalMessages").textContent =
                stats.totalMessages;

            document.getElementById("totalReports").textContent =
                stats.totalReports;

            document.getElementById("pendingReports").textContent =
                stats.pendingReports;

            console.log("Dashboard statistics updated successfully.");

        } catch (error) {

            console.error("Dashboard update error:", error);

        }

    }

    // Refresh every 30 seconds
    setInterval(updateDashboardStats, refreshInterval);

});