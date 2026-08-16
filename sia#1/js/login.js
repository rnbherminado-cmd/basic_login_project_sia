const el = id => document.getElementById(id);
const msg = el('message');

function showMessage(text, type) {
	msg.textContent = text;
	msg.className = 'msg ' + (type === 'ok' ? 'ok' : 'error');
	msg.style.display = 'block'
}

el('loginForm').addEventListener('submit', async e => {
	e.preventDefault();
	msg.style.display = 'none';
	const email = el('email').value.trim();
	const password = el('password').value;
	
	// Validate email format
	if (!email.includes('@')) {
		showMessage('Email must contain @', 'error');
		return;
	}
	
	// Validate password length
	if (password.length < 8) {
		showMessage('Password must be at least 8 characters', 'error');
		return;
	}
	
	const data = {
		email: email,
		password: password
	};
	try {
		const res = await fetch('../php/auth/login.php', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json'
			},
			body: JSON.stringify(data)
		});
		const j = await res.json();
		if (j.success) {
			showMessage('Login successful — redirecting...', 'ok');
			setTimeout(() => window.location.href = '../php/dashboard.php', 700)
		} else {
			showMessage(j.message || 'Login failed', 'error')
		}
	} catch (err) {
		showMessage('Network or server error', 'error')
	}
});

el('showRegister').addEventListener('click', () => {
	el('loginForm').style.display = 'none';
	el('registerForm').style.display = 'block';
	msg.style.display = 'none'
})
el('showLogin')?.addEventListener('click', () => {
	el('loginForm').style.display = 'block';
	el('registerForm').style.display = 'none';
	msg.style.display = 'none'
})

el('registerForm').addEventListener('submit', async e => {
	e.preventDefault();
	msg.style.display = 'none';
	const fname = el('r_fname').value.trim();
	const lname = el('r_lname').value.trim();
	const email = el('r_email').value.trim();
	const password = el('r_password').value;
	
	// Validate email format
	if (!email.includes('@')) {
		showMessage('Email must contain @', 'error');
		return;
	}
	
	// Validate password length
	if (password.length < 8) {
		showMessage('Password must be at least 8 characters', 'error');
		return;
	}
	
	const data = {
		fname: fname,
		mname: el('r_mname').value.trim(),
		lname: lname,
		email: email,
		password: password
	};
	try {
		const res = await fetch('../php/auth/register.php', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json'
			},
			body: JSON.stringify(data)
		});
		const j = await res.json();
		if (j.success) {
			showMessage('Account created. Please sign in.', 'ok');
			el('registerForm').style.display = 'none';
			el('loginForm').style.display = 'block'
		} else {
			showMessage(j.message || 'Registration failed', 'error')
		}
	} catch (err) {
		showMessage('Network or server error', 'error')
	}
});
