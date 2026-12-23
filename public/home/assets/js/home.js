/* â”€â”€â”€ Page / Tab navigation â”€â”€â”€ */
function showPage(pageId) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
  var page = document.getElementById('page-' + pageId);
  if (page) page.classList.add('active');
  document.querySelectorAll('.nav-btn').forEach(function(btn) {
    if (btn.getAttribute('onclick') && btn.getAttribute('onclick').indexOf("'" + pageId + "'") !== -1) {
      btn.classList.add('active');
    }
  });
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
function showTab(pageId, tabId, btn) {
  var prefix = pageId + '-tab-';
  document.querySelectorAll('[id^="' + prefix + '"]').forEach(function(t) { t.classList.remove('active'); });
  var tab = document.getElementById(prefix + tabId);
  if (tab) tab.classList.add('active');
  if (btn) {
    var parentMenu = btn.closest('.sidebar-menu') || btn.closest('.tab-bar');
    if (parentMenu) parentMenu.querySelectorAll('button').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
  }
}

/* â”€â”€â”€ All Issues Sidebar Logic â”€â”€â”€ */
function toggleVol(btn, volNum) {
  var isActive = btn.classList.contains('active');
  // Close all
  document.querySelectorAll('.vol-trigger').forEach(function(b) { b.classList.remove('active'); });
  document.querySelectorAll('.vol-issues').forEach(function(d) { d.classList.remove('open'); });
  // Open clicked (toggle)
  if (!isActive) {
    btn.classList.add('active');
    var sub = document.getElementById('vol-issues-' + volNum);
    if (sub) sub.classList.add('open');
  }
}

function showIssuePanel(vol, issue, btn) {
  // Mark active
  document.querySelectorAll('.issue-trigger').forEach(function(b) { b.classList.remove('active'); });
  btn.classList.add('active');

  // Hide empty state and show issue panel
  document.getElementById('panel-empty').style.display = 'none';
  var panel = document.getElementById('panel-issue');
  panel.style.display = 'block';

  // Update static fields
  document.getElementById('panel-title').textContent = 'Volume ' + vol + ', Issue ' + issue;
  document.getElementById('panel-cover-vol').textContent = 'Vol ' + vol + ' · Iss ' + issue;
  
  // Update view button to show articles page
  document.getElementById('panel-view-btn').onclick = function() {
    window.location.href = 'public/pages/published-articles/?volume=' + vol + '&issue=' + issue;
  };

  // AJAX fetch full issue page content
  var xhr = new XMLHttpRequest();
  xhr.open('GET', 'ajax/get_issue_content.php?volume=' + vol + '&issue=' + issue, true);
  xhr.onload = function() {
    if (xhr.status === 200) {
      try {
        var data = JSON.parse(xhr.responseText);
        
        // Update issue metadata
        document.getElementById('panel-date').textContent = data.pub_date || '';
        document.getElementById('panel-count').textContent = data.articles ? data.articles.length : 0;
        
        // Show full page content
        var contentArea = document.getElementById('panel-articles-list');
        contentArea.innerHTML = '';
        
        if (data.page_content) {
          // Display the full page content
          contentArea.innerHTML = '<div class="issue-page-content">' + data.page_content + '</div>';
        } else if (data.articles && data.articles.length > 0) {
          // Fallback to article list if no page content
          data.articles.forEach(function(a, idx) {
            contentArea.innerHTML +=
              '<div class="article-row">' +
                '<div class="article-row-num">' + (idx + 1) + '</div>' +
                '<div class="article-row-body">' +
                  '<div class="article-row-type">' + (a.category || 'Article') + '</div>' +
                  '<div class="article-row-title">' + a.title + '</div>' +
                  '<div class="article-row-author">' + (a.author_name || '') + '</div>' +
                  '<div class="article-row-doi">DOI: Pending</div>' +
                  '<div class="article-row-actions">' +
                    '<button class="btn-sm btn-sm-gold">Read PDF</button>' +
                    '<button class="btn-sm btn-sm-outline">Abstract</button>' +
                  '</div>' +
                '</div>' +
              '</div>';
          });
        } else {
          contentArea.innerHTML = '<div class="no-articles-msg">No content found for this issue.</div>';
        }
      } catch(e) {
        document.getElementById('panel-articles-list').innerHTML =
          '<div class="no-articles-msg">Could not load articles.</div>';
      }
    }
  };
  xhr.send();
}

/* Auto-open first issue if volumes exist */
window.addEventListener('DOMContentLoaded', function() {
  var firstIssue = document.querySelector('.issue-trigger');
  if (firstIssue) {
    firstIssue.click();
  }
});
