function openSearch() {
  document.getElementById("myOverlay").style.display = "block";
}

function closeSearch() {
  document.getElementById("myOverlay").style.display = "none";
}

const menuButton = document.getElementById("menuBtn");
if (menuButton) {
  menuButton.onclick = function () {
    const sidebar = document.getElementById("sidebar");
    if (sidebar) {
      sidebar.classList.toggle("show");
    }
  };
}

const loadMoreButton = document.getElementById("loadmore");
if (loadMoreButton) {
  let offset = Number.parseInt(loadMoreButton.dataset.offset || "10", 10);
  const category = loadMoreButton.dataset.category || "";

  loadMoreButton.addEventListener("click", async function () {
    loadMoreButton.disabled = true;
    loadMoreButton.textContent = "LOADING...";

    try {
      const params = new URLSearchParams({ offset: String(offset) });
      if (category) {
        params.set("category", category);
      }

      const response = await fetch("load_more.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: params
      });

      if (!response.ok) {
        throw new Error(`Could not load more posts (${response.status})`);
      }

      const posts = await response.text();
      if (!posts.trim()) {
        loadMoreButton.textContent = "NO MORE POSTS";
        loadMoreButton.disabled = true;
        return;
      }

      const postsContainer = document.getElementById("postsContainer");
      if (!postsContainer) {
        throw new Error("Posts container was not found");
      }

      postsContainer.insertAdjacentHTML("beforeend", posts);
      offset += 4;
      loadMoreButton.dataset.offset = String(offset);
      loadMoreButton.textContent = "MORE POSTS";
      loadMoreButton.disabled = false;
    } catch (error) {
      console.error(error);
      loadMoreButton.textContent = "TRY AGAIN";
      loadMoreButton.disabled = false;
    }
  });
}



