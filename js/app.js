const API_URL = "api/items.php";
let allItems = [];

document.addEventListener("DOMContentLoaded", loadItems);
document.getElementById("typeFilter").addEventListener("change", renderItems);

async function loadItems() {
    try {
        const res = await fetch(API_URL);
        allItems = await res.json();
        renderItems();
    } catch (err) {
        console.error("Failed to fetch items:", err);
    }
}

function renderItems() {
    const container = document.getElementById("itemsContainer");
    const filter = document.getElementById("typeFilter").value;
    container.innerHTML = "";

    const filtered = filter === "All"
        ? allItems
        : allItems.filter(item => item.item_type === filter);

    if (filtered.length === 0) {
        container.innerHTML = "<p class='meta'>No matching reports found.</p>";
        return;
    }

    filtered.forEach(item => {
        const card = document.createElement("div");
        card.className = `item-card type-${item.item_type}`;
        card.innerHTML = `
            <div class="item-top">
                <strong>${sanitize(item.item_name)}</strong>
                <span class="tag ${item.item_type}">${item.item_type}</span>
            </div>
            <p class="meta">
                Location: ${sanitize(item.location)} &bull;
                Reported by ${sanitize(item.reporter_name)} &bull;
                Contact: ${sanitize(item.contact_info)}
            </p>
            <p>${sanitize(item.description)}</p>
            <div class="controls">
                <select onchange="changeStatus(${item.id}, this.value)">
                    <option value="Open" ${item.status === "Open" ? "selected" : ""}>Open</option>
                    <option value="Claimed" ${item.status === "Claimed" ? "selected" : ""}>Claimed</option>
                    <option value="Returned" ${item.status === "Returned" ? "selected" : ""}>Returned</option>
                </select>
                <button class="btn-remove" onclick="removeItem(${item.id})">Delete</button>
            </div>
        `;
        container.appendChild(card);
    });
}

document.getElementById("itemForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const payload = {
        reporter_name: document.getElementById("reporterName").value.trim(),
        item_type: document.getElementById("itemType").value,
        item_name: document.getElementById("itemName").value.trim(),
        location: document.getElementById("location").value.trim(),
        contact_info: document.getElementById("contactInfo").value.trim(),
        description: document.getElementById("description").value.trim()
    };

    try {
        const res = await fetch(API_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        if (res.ok) {
            e.target.reset();
            loadItems();
        }
    } catch (err) {
        console.error("Failed to submit report:", err);
    }
});

async function changeStatus(id, status) {
    try {
        await fetch(API_URL, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id, status })
        });
        loadItems();
    } catch (err) {
        console.error("Failed to update status:", err);
    }
}

async function removeItem(id) {
    if (!confirm("Delete this report?")) return;
    try {
        await fetch(`${API_URL}?id=${id}`, { method: "DELETE" });
        loadItems();
    } catch (err) {
        console.error("Failed to delete report:", err);
    }
}

function sanitize(text) {
    return String(text).replace(/[&<>"']/g, ch => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    }[ch]));
}