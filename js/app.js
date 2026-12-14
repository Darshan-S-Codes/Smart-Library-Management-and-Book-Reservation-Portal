$(function () {
  $('.menu-toggle').on('click', function () { $('#sidebar').toggleClass('open'); });

  $('.side-nav a').each(function () {
    if (window.location.pathname.endsWith($(this).attr('href'))) $(this).addClass('active');
  });

  $('.password-toggle').on('click', function () {
    const input = $(this).siblings('input');
    const show = input.attr('type') === 'password';
    input.attr('type', show ? 'text' : 'password');
    $(this).find('i').attr('class', show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye');
  });

  $('.confirm-form').on('submit', function () {
    return window.confirm('Confirm this transaction?');
  });

  $('#toggleBookForm').on('click', function () {
    $('#bookForm').slideToggle(180);
  });

  $('#toggleStudentForm').on('click', function () {
    $('#studentForm').slideToggle(180);
  });

  $('#toggleIssueForm').on('click', function () {
    $('#issueForm').slideToggle(180);
  });

  $('#toggleFineForm').on('click', function () {
    $('#fineForm').slideToggle(180);
  });

  $('input[name="borrow_date"], #returnDate').on('change', function () {
    const borrow = $('input[name="borrow_date"]').val();
    const due = $('#returnDate').val();
    if (borrow && due && due <= borrow) {
      alert('Expected return date must be after the borrow date.');
      $('#returnDate').val('');
    }
  });

  $('#registrationForm').on('submit', function () {
    const password = $(this).find('[name="password"]').val();
    const confirm = $(this).find('[name="confirm_password"]').val();
    if (password !== confirm) {
      alert('Passwords do not match.');
      return false;
    }
  });

  let searchTimer;
  $('#catalogueSearch').on('input', function () {
    clearTimeout(searchTimer);
    const query = $(this).val().trim();
    if (query.length < 2) return;
    searchTimer = setTimeout(function () {
      $.getJSON('actions/book_search.php', { q: query }).done(function (books) {
        const grid = $('#bookGrid');
        grid.empty();
        if (!books.length) {
          grid.html('<div class="empty-state wide"><i class="fa-solid fa-magnifying-glass"></i><p>No books match this search.</p></div>');
          return;
        }
        books.forEach(function (book) {
          const available = Number(book.available_copies) > 0;
          const action = available
            ? '<a class="btn primary small" href="borrow_book.php?book_id=' + book.id + '">Borrow</a>'
            : '<a class="btn amber small" href="reserve_book.php?book_id=' + book.id + '">Reserve</a>';
          grid.append('<article class="book-card"><div class="book-cover"><i class="fa-solid fa-book-open"></i><span>' + $('<div>').text(book.category_name || 'General').html() + '</span></div><div class="book-card-body"><h3>' + $('<div>').text(book.title).html() + '</h3><p>' + $('<div>').text(book.author).html() + '</p><div class="book-meta"><span><i class="fa-solid fa-barcode"></i> ' + $('<div>').text(book.isbn).html() + '</span><span class="status ' + (available ? 'available' : 'unavailable') + '">' + (available ? 'Available' : 'Unavailable') + '</span></div><div class="book-actions"><a class="btn secondary small" href="book_details.php?id=' + book.id + '">Details</a>' + action + '</div></div></article>');
        });
      });
    }, 280);
  });

  $('#globalSearch').on('keydown', function (event) {
    if (event.key === 'Enter') {
      const value = $(this).val().trim();
      if (value) window.location.href = 'book_catalogue.php?q=' + encodeURIComponent(value);
    }
  });
});
