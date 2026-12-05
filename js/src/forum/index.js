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

    // Same HTML entity handling as core's updateTitle (flarum/framework#3684).
    document.title = new DOMParser().parseFromString(count + this.title, 'text/html').body.innerText;
  });
});
