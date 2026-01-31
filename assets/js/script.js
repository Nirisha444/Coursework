document.addEventListener("DOMContentLoaded", () => {
    const membershipInput = document.getElementById('membership');
    const membershipMsg = document.getElementById('membershipMsg');

    if (!membershipInput || !membershipMsg) return;

    membershipInput.addEventListener('input', () => {
        const value = membershipInput.value.trim();

        if (!value) {
            membershipMsg.textContent = '';
            return;
        }

        fetch(`ajax_validate_membership.php?membership=${encodeURIComponent(value)}`)
            .then(res => res.text())
            .then(data => membershipMsg.innerHTML = data)
            .catch(err => {
                membershipMsg.textContent = 'Error checking membership';
                console.error(err);
            });
    });
});
