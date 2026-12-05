import app from 'flarum/forum/app';
import { override } from 'flarum/common/extend';
import Application from 'flarum/common/Application';

app.initializers.add('ianm-no-meta-title', () => {
  override(Application.prototype, 'updateTitle', function (original) {
    const onHomepage = m.route.get() === this.forum.attribute('basePath') + '/';

    if (onHomepage || !this.title) {
      return original();
    }

    const count = this.titleCount ? `(${this.titleCount}) ` : '';

    // Decodes HTML entities like core (flarum/framework#3684), but as RCDATA, so literal tags in a title stay text and no elements are parsed.
    const decoder = document.createElement('textarea');
    decoder.innerHTML = count + this.title;
    document.title = decoder.value;
  });
});
