const searchInput = document.getElementById("memberSearch");
const resultsBox = document.getElementById("memberResults");
const selectedMemberId = document.getElementById("selectedMemberId");

if (searchInput && resultsBox && selectedMemberId) {
    searchInput.addEventListener("keyup", function () {
        const q = searchInput.value.trim();

        if (q.length < 1) {
            resultsBox.innerHTML = "";
            selectedMemberId.value = "";
            return;
        }

        fetch("ajax_member_search.php?q=" + encodeURIComponent(q))
            .then((response) => response.json())
            .then((members) => {
                resultsBox.innerHTML = "";
                if (!members.length) {
                    resultsBox.innerHTML = "<p class='muted'>No member found.</p>";
                    return;
                }

                members.forEach((member) => {
                    const item = document.createElement("div");
                    item.className = "search-item";
                    item.textContent = member.full_name + " (" + member.email + ")";
                    item.addEventListener("click", function () {
                        selectedMemberId.value = member.member_id;
                        searchInput.value = member.full_name;
                        resultsBox.innerHTML = "";
                    });
                    resultsBox.appendChild(item);
                });
            })
            .catch(() => {
                resultsBox.innerHTML = "<p class='muted'>Search failed.</p>";
            });
    });
}
